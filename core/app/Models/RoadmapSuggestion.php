<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoadmapSuggestion extends Model
{
    protected $fillable = ['roadmap_id', 'proposed_structure', 'reason', 'status'];

    protected function casts(): array
    {
        return [
            'proposed_structure' => 'array',
        ];
    }

    public function roadmap()
    {
        return $this->belongsTo(Roadmap::class);
    }
}
