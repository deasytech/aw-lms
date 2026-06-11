<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeHero extends Model
{
  protected $fillable = [
    'subtitle',
    'title',
    'highlight_one',
    'highlight_two',
    'description',
    'background_image',
    'is_active',
  ];

  protected $casts = [
    'is_active' => 'boolean',
  ];
}
