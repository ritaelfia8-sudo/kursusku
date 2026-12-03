<?php

namespace App\Services;

use App\Models\Participant;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Dipakai bersama oleh form publik DAN form edit Participant milik staff,
 * supaya "Foto Participant diganti -> foto baru tampil" konsisten.
 */
class ParticipantPhotoService
{
    public function replace(Participant $participant, UploadedFile $file): void
    {
        $old  = $participant->photo;
        $path = $file->storePublicly('participants', 'public');

        $participant->photo = $path;
        $participant->save();

        if ($old && Storage::disk('public')->exists($old)) {
            Storage::disk('public')->delete($old);
        }
    }

    public function delete(Participant $participant): void
    {
        if ($participant->photo && Storage::disk('public')->exists($participant->photo)) {
            Storage::disk('public')->delete($participant->photo);
        }
        $participant->photo = null;
        $participant->save();
    }
}
