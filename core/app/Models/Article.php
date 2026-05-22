<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = ['trend_update_id', 'content'];

    public function trendUpdate()
    {
        return $this->belongsTo(TrendUpdate::class);
    }
}
