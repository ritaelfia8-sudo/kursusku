<?php

namespace App\Http\Controllers;

use App\Http\Requests\PublicRegistrationRequest;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Services\ParticipantPhotoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PublicRegistrationController extends Controller
{
    public function create(Request $request)
    {
        $courses = Course::where('status', 'open')->orderBy('name')->get();

        // course yang terpilih: dari input sebelumnya, atau dari URL ?course_id=
        $selected = old('course_id', $request->query('course_id'));

        return view('public.register', compact('courses', 'selected'));
    }

    public function store(PublicRegistrationRequest $request, ParticipantPhotoService $photoService)
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, $data, $photoService) {
            // kunci baris course supaya kuota tidak terlampaui
            $course = Course::lockForUpdate()->findOrFail($data['course_id']);

            if ($course->status !== 'open') {
                throw ValidationException::withMessages(['course_id' => 'Course sudah ditutup.']);
            }

            if (Enrollment::where('course_id', $course->id)->count() >= $course->quota) {
                throw ValidationException::withMessages(['course_id' => 'Kuota course sudah penuh.']);
            }

            // email lama memakai participant lama
            $participant = Participant::where('email', $data['email'])->first();

            if (! $participant) {
                $participant = new Participant();
                $participant->email = $data['email'];
                $participant->name = $data['name'];
                $participant->phone = $data['phone'];
                $participant->save();
            }

            if (Enrollment::where('participant_id', $participant->id)->where('course_id', $course->id)->exists()) {
                throw ValidationException::withMessages(['email' => 'Email ini sudah terdaftar di course tersebut.']);
            }

            $enrollment = new Enrollment();
            $enrollment->participant_id = $participant->id;
            $enrollment->course_id = $course->id;
            $enrollment->save();

            if ($request->hasFile('photo')) {
                $photoService->replace($participant, $request->file('photo'));
            }
        });

        return redirect()->route('register.success');
    }

    public function success()
    {
        return view('public.success');
    }
}