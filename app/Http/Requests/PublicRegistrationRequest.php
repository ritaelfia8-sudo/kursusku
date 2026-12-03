<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PublicRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // halaman publik
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name'  => trim((string) $this->input('name')),
            'email' => Str::lower(trim((string) $this->input('email'))),
            'phone' => preg_replace('/[\s\-\.]/', '', (string) $this->input('phone')),
        ]);
    }

    public function rules(): array
    {
        return [
            // hanya course berstatus open yang valid -> course closed/draft ditolak di server
            'course_id' => ['required', 'integer', Rule::exists('courses', 'id')->where('status', 'open')],
            'name'      => ['required', 'string', 'min:3', 'max:100'],
            'email'     => ['required', 'email:rfc', 'max:150'],
            'phone'     => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'photo'     => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'course_id.required' => 'Silakan pilih course terlebih dahulu.',
            'course_id.exists'   => 'Course tidak tersedia atau pendaftarannya sudah ditutup.',
            'name.required'      => 'Nama lengkap wajib diisi.',
            'name.min'           => 'Nama minimal 3 karakter.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'phone.required'     => 'Nomor HP wajib diisi.',
            'phone.regex'        => 'Nomor HP tidak valid. Contoh: 081234567890.',
            'photo.image'        => 'File harus berupa gambar.',
            'photo.mimes'        => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max'          => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
