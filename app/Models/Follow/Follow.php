<?php

namespace App\Models\Follow;

use Illuminate\Database\Eloquent\Model;

class Follow extends Model
{
    protected $fillable = [
        'user_id',
        'show_id',
        'show_name',
        'show_image'
    ];
}
