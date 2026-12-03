<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PublicRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function makeCourse(string $status = 'open', int $quota = 50): Course
    {
        return Course::create([
            'code'        => 'T-' . strtoupper(Str::random(6)),
            'name'        => 'Course Test ' . Str::random(4),
            'description' => 'Course untuk pengujian otomatis',
            'fee'         => 100000,
            'quota'       => $quota,
            'start_date'  => now()->addMonth()->toDateString(),
            'status'      => $status,
        ]);
    }

    private function payload(Course $course, string $email, array $extra = []): array
    {
        return array_merge([
            'course_id' => $course->id,
            'name'      => 'Peserta Uji',
            'email'     => $email,
            'phone'     => '081234567890',
        ], $extra);
    }

    private function newEmail(): string
    {
        return 'uji_' . Str::lower(Str::random(8)) . '@example.test';
    }

    public function test_1_visitor_membuka_form_tanpa_login(): void
    {
        $this->get('/daftar')->assertOk();
    }

    public function test_2_visitor_mendaftar_course_open_berhasil(): void
    {
        $course = $this->makeCourse('open');

        $this->post('/daftar', $this->payload($course, $this->newEmail()))
            ->assertRedirect(route('register.success'));
    }

    public function test_3_course_closed_ditolak(): void
    {
        $course = $this->makeCourse('closed');

        $this->post('/daftar', $this->payload($course, $this->newEmail()))
            ->assertSessionHasErrors('course_id');

        $this->assertSame(0, Enrollment::where('course_id', $course->id)->count());
    }

    public function test_4_email_baru_membuat_participant_baru(): void
    {
        $course = $this->makeCourse();
        $email  = $this->newEmail();

        $this->post('/daftar', $this->payload($course, $email));

        $this->assertSame(1, Participant::where('email', $email)->count());
    }

    public function test_5_email_lama_memakai_participant_lama(): void
    {
        $courseA = $this->makeCourse();
        $courseB = $this->makeCourse();
        $email   = $this->newEmail();

        $this->post('/daftar', $this->payload($courseA, $email));
        $this->post('/daftar', $this->payload($courseB, $email));

        $this->assertSame(1, Participant::where('email', $email)->count(), 'Participant tidak boleh dobel');

        $participant = Participant::where('email', $email)->first();
        $this->assertSame(2, Enrollment::where('participant_id', $participant->id)->count());
    }

    public function test_6_course_yang_sama_dua_kali_ditolak(): void
    {
        $course = $this->makeCourse();
        $email  = $this->newEmail();

        $this->post('/daftar', $this->payload($course, $email));
        $this->post('/daftar', $this->payload($course, $email))
            ->assertSessionHasErrors('email');

        $participant = Participant::where('email', $email)->first();
        $this->assertSame(1, Enrollment::where('participant_id', $participant->id)
            ->where('course_id', $course->id)->count());
    }

    public function test_7_upload_jpg_berhasil(): void
    {
        Storage::fake('public');
        $course = $this->makeCourse();
        $email  = $this->newEmail();

        $this->post('/daftar', $this->payload($course, $email, [
            'photo' => UploadedFile::fake()->image('foto.jpg', 300, 300),
        ]))->assertRedirect(route('register.success'));

        $participant = Participant::where('email', $email)->first();
        $this->assertNotNull($participant->photo);
        Storage::disk('public')->assertExists($participant->photo);
    }

    public function test_8_upload_file_bukan_gambar_ditolak(): void
    {
        Storage::fake('public');
        $course = $this->makeCourse();
        $email  = $this->newEmail();

        $this->post('/daftar', $this->payload($course, $email, [
            'photo' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]))->assertSessionHasErrors('photo');

        $this->assertSame(0, Participant::where('email', $email)->count());
    }

    public function test_9_foto_diganti_foto_baru_tampil(): void
    {
        Storage::fake('public');
        $courseA = $this->makeCourse();
        $courseB = $this->makeCourse();
        $email   = $this->newEmail();

        $this->post('/daftar', $this->payload($courseA, $email, [
            'photo' => UploadedFile::fake()->image('lama.jpg', 300, 300),
        ]));
        $fotoLama = Participant::where('email', $email)->first()->photo;

        $this->post('/daftar', $this->payload($courseB, $email, [
            'photo' => UploadedFile::fake()->image('baru.png', 400, 400),
        ]));
        $fotoBaru = Participant::where('email', $email)->first()->photo;

        $this->assertNotSame($fotoLama, $fotoBaru, 'Foto harus berganti');
        Storage::disk('public')->assertExists($fotoBaru);
    }

    public function test_10_tanpa_foto_default_avatar_tampil(): void
    {
        $course = $this->makeCourse();
        $email  = $this->newEmail();

        $this->post('/daftar', $this->payload($course, $email));

        $participant = Participant::where('email', $email)->first();
        $this->assertNull($participant->photo);
        $this->assertStringContainsString('default-avatar.svg', $participant->photo_url);
    }
}