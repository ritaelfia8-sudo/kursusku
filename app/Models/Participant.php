<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Participant extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'photo'];

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    // URL foto; jika belum ada foto -> default avatar
    protected function photoUrl(): Attribute
    {
        return Attribute::get(function () {
            if ($this->photo && Storage::disk('public')->exists($this->photo)) {
                return Storage::disk('public')->url($this->photo);
            }
            return asset('images/default-avatar.svg');
        });
    }
}
