<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class DummyCourseSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Web Modern', 'Web Dasar Lanjutan', 'Laravel Pemula', 'Laravel Menengah',
            'PHP OOP', 'PHP Dasar', 'MySQL Query', 'MySQL Desain Tabel',
            'JavaScript Modern', 'jQuery Praktis', 'Bootstrap Layout', 'REST API Sederhana',
            'Git dan GitHub', 'HTML Semantik', 'CSS Responsif', 'Blade Template',
            'Eloquent ORM', 'Validasi Form', 'Autentikasi Dasar', 'Deploy Laravel',
            'Testing Aplikasi', 'UI UX Dasar', 'Keamanan Web', 'Unik Sekali Kursus',
        ];
        $statuses = ['open', 'closed', 'draft'];

        foreach ($names as $i => $name) {
            Course::create([
                'code' => sprintf('DMY-%02d', $i + 1),
                'name' => $name,
                'description' => 'Data dummy untuk uji pagination.',
                'fee' => 200000 + ($i * 25000),
                'quota' => 20,
                'start_date' => now()->addDays(10 + $i)->toDateString(),
                'status' => $statuses[$i % 3],
            ]);
        }
    }
}