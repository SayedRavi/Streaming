<?php

namespace App\Models\Episode;

use Illuminate\Database\Eloquent\Model;

class Episode extends Model
{
    protected $fillable = [
        'show_id',
        'episode_name',
        'video',
        'thumbnail'
    ];
}
