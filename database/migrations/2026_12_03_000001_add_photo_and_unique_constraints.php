<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('participants', 'photo')) {
            Schema::table('participants', function (Blueprint $t) {
                $t->string('photo')->nullable();
            });
        }

        // Cegah duplikasi di level database (jika data lama sudah ada duplikat, index dilewati)
        try {
            Schema::table('enrollments', function (Blueprint $t) {
                $t->unique(['participant_id', 'course_id'], 'enrollments_participant_course_unique');
            });
        } catch (\Throwable $e) {
            logger()->warning('Unique enrollments dilewati: ' . $e->getMessage());
        }

        try {
            Schema::table('participants', function (Blueprint $t) {
                $t->unique('email', 'participants_email_unique');
            });
        } catch (\Throwable $e) {
            logger()->warning('Unique email dilewati: ' . $e->getMessage());
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('participants', 'photo')) {
            Schema::table('participants', fn (Blueprint $t) => $t->dropColumn('photo'));
        }
    }
};
