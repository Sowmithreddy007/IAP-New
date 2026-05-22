<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['title', 'description', 'date', 'speaker_name', 'link'];

    protected function casts(): array
    {
        return [
            'date' => 'datetime',
        ];
    }

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }
}
