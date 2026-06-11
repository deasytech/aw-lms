<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUs extends Model
{
    protected $fillable = [
        'title',
        'content',
        'image',
        'mission_title',
        'mission_content',
        'vision_title',
        'vision_content',
        'values_title',
        'values_content',
    ];
}
