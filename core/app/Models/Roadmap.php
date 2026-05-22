<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Roadmap extends Model
{
    protected $fillable = ['year', 'title', 'structure'];

    protected function casts(): array
    {
        return [
            'structure' => 'array',
        ];
    }
}
