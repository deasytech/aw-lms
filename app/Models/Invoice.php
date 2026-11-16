<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Invoice extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'live_training_id',
        'payment_id',
        'invoice_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'customer_company',
        'invoice_date',
        'due_date',
        'status',
        'notes',
        'terms',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'total_amount',
        'currency',
        'payment_method',
        'sent_at',
        'paid_at',
        'bank_payment_confirmed_at',
        'confirmed_by',
        'pdf_path',
        'receipt_path',
        'receipt_original_name',
        'receipt_uploaded_at',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'due_date' => 'date',
        'sent_at' => 'datetime',
        'paid_at' => 'datetime',
        'bank_payment_confirmed_at' => 'datetime',
        'receipt_uploaded_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function liveTraining(): BelongsTo
    {
        return $this->belongsTo(LiveTraining::class);
    }

    /**
     * Guests (no website account) pay for live training invoices, so access is
     * also granted to the browser session that created the invoice.
     */
    public function grantSessionAccess(): void
    {
        $numbers = session('guest_invoices', []);
        $numbers[] = $this->invoice_number;
        session(['guest_invoices' => array_values(array_unique($numbers))]);
    }

    public function isAccessibleBy(?User $user): bool
    {
        if ($user && $this->user_id && $this->user_id === $user->id) {
            return true;
        }

        return in_array($this->invoice_number, session('guest_invoices', []), true);
    }

    public static function generateInvoiceNumber(): string
    {
        $prefix = 'INV';
        $date = now()->format('Ymd');
        $random = strtoupper(Str::random(6));

        return "{$prefix}-{$date}-{$random}";
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($invoice) {
            if (empty($invoice->invoice_number)) {
                $invoice->invoice_number = static::generateInvoiceNumber();
            }
            if (empty($invoice->invoice_date)) {
                $invoice->invoice_date = now();
            }
        });

        static::updated(function (Invoice $invoice) {
            $invoice->enrollIfPaid();
        });
    }

    /**
     * Grant course access once the invoice is confirmed paid. Enrollment is
     * intentionally withheld until this point so unpaid invoices never
     * unlock the course dashboard.
     */
    public function enrollIfPaid(): void
    {
        if (!$this->wasChanged('status') || $this->status !== 'paid') {
            return;
        }

        // Live training: paid invoice (Paystack or confirmed bank transfer)
        // registers the participant for the session.
        if ($this->live_training_id && $training = $this->liveTraining) {
            \App\Services\LiveTrainingRegistrationService::register($training, [
                'name' => $this->customer_name,
                'email' => $this->customer_email,
                'phone' => $this->customer_phone,
                'company' => $this->customer_company,
            ], $this->user_id ? User::find($this->user_id) : null, $this->payment_id ? Payment::find($this->payment_id) : null);

            return;
        }

        if (!$this->user_id || !$this->course_id) {
            return;
        }

        Enrollment::firstOrCreate([
            'user_id' => $this->user_id,
            'course_id' => $this->course_id,
        ], [
            'progress' => 0,
        ]);
    }

    public function calculateTotals(): void
    {
        $this->subtotal = $this->items()->sum('total_price');
        $this->total_amount = $this->subtotal + $this->tax_amount - $this->discount_amount;
    }

    public function markAsSent(): void
    {
        $this->update([
            'status' => 'sent',
            'sent_at' => now(),
        ]);
    }

    public function markAsPaid(): void
    {
        $this->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);
    }

    public function confirmBankPayment(User $user): void
    {
        $this->update([
            'status' => 'paid',
            'bank_payment_confirmed_at' => now(),
            'confirmed_by' => $user->id,
            'paid_at' => now(),
        ]);
    }

    public function isOverdue(): bool
    {
        if ($this->status === 'paid' || !$this->due_date) {
            return false;
        }

        return $this->due_date->isPast();
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('invoice_date', [$startDate, $endDate]);
    }

    public function getStatusColor(): string
    {
        return match ($this->status) {
            'draft' => 'gray',
            'sent' => 'info',
            'paid' => 'success',
            'overdue' => 'danger',
            'cancelled' => 'warning',
            default => 'gray',
        };
    }

    public function getStatusIcon(): string
    {
        return match ($this->status) {
            'draft' => 'heroicon-o-pencil',
            'sent' => 'heroicon-o-paper-airplane',
            'paid' => 'heroicon-o-check-circle',
            'overdue' => 'heroicon-o-exclamation-triangle',
            'cancelled' => 'heroicon-o-x-circle',
            default => 'heroicon-o-question-mark-circle',
        };
    }

    public function getCurrencySymbolAttribute(): string
    {
        return match ($this->currency) {
            'USD' => '$',
            'NGN' => '₦',
            default => $this->currency . ' ',
        };
    }

    public function formatAmount($amount): string
    {
        return $this->currency_symbol . number_format($amount, 2);
    }

    public function getFormattedTotalAmountAttribute(): string
    {
        return $this->formatAmount($this->total_amount);
    }

    public function getFormattedSubtotalAttribute(): string
    {
        return $this->formatAmount($this->subtotal);
    }

    public function getFormattedTaxAmountAttribute(): string
    {
        return $this->formatAmount($this->tax_amount);
    }

    public function getFormattedDiscountAmountAttribute(): string
    {
        return $this->formatAmount($this->discount_amount);
    }
}
