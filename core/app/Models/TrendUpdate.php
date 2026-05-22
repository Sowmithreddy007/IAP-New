<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrendUpdate extends Model
{
    protected $fillable = ['title', 'summary', 'bullet_points', 'status', 'published_at'];

    protected function casts(): array
    {
        return [
            'bullet_points' => 'array',
            'published_at' => 'datetime',
        ];
    }

    public function article()
    {
        return $this->hasOne(Article::class);
    }
}
