<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'thumbnail',
        'price',
        'currency',
        'is_free',
        'status',
        'created_by',
        'category',
        'delivery_type',
        'sub_category',
        'learning_option',
        'course_date',
        'venue',
        'level',
        'language',
        'duration',
        'instructor_name',
        'instructor_avatar',
        'rating',
        'students_count',
        'lessons_count',
        'content',
        'international_certificate',
        'has_curriculum',
        'curriculum',
        'intro_video',
        'course_pdf',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_free' => 'boolean',
        'learning_option' => 'array',
        'delivery_type' => 'string',
        'course_date' => 'date',
        'rating' => 'float',
        'students_count' => 'integer',
        'lessons_count' => 'integer',
        'content' => 'array',
        'international_certificate' => 'boolean',
        'has_curriculum' => 'boolean',
        'curriculum' => 'string',
        'intro_video' => 'string',
        'course_pdf' => 'string',
    ];

    protected const CURRENCY_SYMBOLS = [
        'NGN' => '₦',
        'USD' => '$',
    ];

    public function modules()
    {
        return $this->hasMany(CourseModule::class)->orderBy('order');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function payments()
    {
        return $this->morphMany(Payment::class, 'payable');
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getFormattedPriceAttribute()
    {
        if ($this->is_free) {
            return 'Free';
        }
        $symbol = self::CURRENCY_SYMBOLS[$this->currency] ?? $this->currency . ' ';
        return $symbol . number_format($this->price, 2);
    }

    public function getCurrencySymbolAttribute()
    {
        return self::CURRENCY_SYMBOLS[$this->currency] ?? $this->currency;
    }

    public function getLearningOptionsStringAttribute()
    {
        $learningOptions = $this->learning_option;

        if (!filled($learningOptions)) {
            return 'Not specified';
        }

        if (!is_array($learningOptions)) {
            return (string) $learningOptions;
        }

        // Flatten nested arrays
        $flatOptions = [];
        foreach ($learningOptions as $option) {
            if (is_array($option)) {
                $flatOptions = array_merge($flatOptions, $option);
            } else {
                $flatOptions[] = $option;
            }
        }

        // Filter out any non-string values and implode
        $flatOptions = array_filter($flatOptions, fn($opt) => is_string($opt) || is_numeric($opt));

        return !empty($flatOptions) ? implode(', ', $flatOptions) : 'Not specified';
    }

    public function getRatingStarsAttribute()
    {
        $fullStars = floor($this->rating);
        $halfStar = $this->rating - $fullStars >= 0.5 ? 1 : 0;
        $emptyStars = 5 - $fullStars - $halfStar;

        return [
            'full' => $fullStars,
            'half' => $halfStar,
            'empty' => $emptyStars
        ];
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('sub_category', $category);
    }

    public function scopeByMainCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByLevel($query, $level)
    {
        return $query->where('level', $level);
    }

    public function scopeByLanguage($query, $language)
    {
        return $query->where('language', $language);
    }

    public function scopePriceRange($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        });
    }
}
