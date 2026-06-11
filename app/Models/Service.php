<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
  use HasFactory, SoftDeletes;

  protected $fillable = [
    'title',
    'slug',
    'description',
    'content',
    'images',
    'thumbnail',
    'status',
    'order',
    'featured',
    'meta_title',
    'meta_description',
  ];

  protected $casts = [
    'status' => 'boolean',
    'featured' => 'boolean',
    'order' => 'integer',
    'images' => 'array', // Cast images to array
  ];

  public function getRouteKeyName()
  {
    return 'slug';
  }
}
