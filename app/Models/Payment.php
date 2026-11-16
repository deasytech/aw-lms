<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'payable_type',
        'payable_id',
        'invoice_id',
        'amount',
        'currency',
        'reference',
        'gateway',
        'status',
        'paid_at',
        'provider',
        'provider_reference',
        'refunded_at',
        'meta',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'refunded_at' => 'datetime',
        'meta' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payable()
    {
        return $this->morphTo();
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function getCurrencySymbolAttribute(): string
    {
        return match ($this->currency) {
            'USD' => '$',
            'NGN' => '₦',
            default => $this->currency . ' ',
        };
    }

    public function getFormattedAmountAttribute(): string
    {
        return $this->currency_symbol . number_format($this->amount, 2);
    }
}
