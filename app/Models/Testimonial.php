<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
  use HasFactory;

  protected $fillable = [
    'name',
    'company',
    'content',
    'image',
    'rating',
    'is_active',
  ];

  protected $casts = [
    'is_active' => 'boolean',
    'rating' => 'integer',
  ];

  /**
   * Scope a query to only include active testimonials.
   *
   * @param  \Illuminate\Database\Eloquent\Builder  $query
   * @return \Illuminate\Database\Eloquent\Builder
   */
  public function scopeActive($query)
  {
    return $query->where('is_active', true);
  }

  /**
   * Scope a query to order testimonials by rating and creation date.
   *
   * @param  \Illuminate\Database\Eloquent\Builder  $query
   * @return \Illuminate\Database\Eloquent\Builder
   */
  public function scopeOrdered($query)
  {
    return $query->active()->orderBy('rating', 'desc')->orderBy('created_at', 'desc');
  }
}
