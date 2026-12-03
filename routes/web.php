<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicRegistrationController;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EnrollmentController;

Route::get('/daftar', [PublicRegistrationController::class, 'create'])->name('register.create');
Route::post('/daftar', [PublicRegistrationController::class, 'store'])->name('register.store');
Route::get('/daftar/berhasil', [PublicRegistrationController::class, 'success'])->name('register.success');

Route::resource('enrollments', EnrollmentController::class)
    ->only(['index', 'create', 'store']);

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('courses', CourseController::class);

Route::get('/courses/{course}/availability', function (Course $course) {
    return response()->json([
        'course' => $course->name,
        'remaining' => $course->quota,
    ]);
})->name('courses.availability');

Route::get('/pendaftaran', function () {
    $courses = Course::where('status', 'open')->orderBy('name')->get();

    return view('enrollments.create', compact('courses'));
})->name('enrollments.create');

Route::post('/pendaftaran/preview', function (Request $request) {
    $data = $request->validate([
        'name' => ['required', 'string', 'min:3', 'max:100'],
        'email' => ['required', 'email'],
        'course_id' => ['required', 'integer', 'exists:courses,id'],
    ]);

    return back()
        ->with('success', 'Form lolos validasi. Pendaftaran akan disimpan pada pertemuan berikutnya.')
        ->withInput();
})->name('enrollments.preview');

// ===== UAS 15 - Bagian 2: Registrasi Visitor (publik, tanpa login) =====
Route::get('/daftar', [PublicRegistrationController::class, 'create'])->name('register.create');
Route::post('/daftar', [PublicRegistrationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('register.store');
Route::get('/daftar/berhasil', [PublicRegistrationController::class, 'success'])->name('register.success');