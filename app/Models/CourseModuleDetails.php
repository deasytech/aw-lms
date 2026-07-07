<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseModuleDetails extends Model
{
    protected $fillable = [
        'title',
        'content',
        'image',
        'is_active',
    ];
}
