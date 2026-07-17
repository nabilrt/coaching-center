<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_no', 'student_id', 'title', 'period_month', 'period_year',
        'amount', 'discount', 'fine', 'net_amount', 'paid_amount',
        'due_date', 'status', 'reminder_sent', 'note', 'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'fine' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'due_date' => 'date',
        'reminder_sent' => 'boolean',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function balance(): float
    {
        return (float) ($this->net_amount - $this->paid_amount);
    }

    /** Recompute net_amount, paid_amount and status from related records. */
    public function recalculate(): void
    {
        $this->net_amount = max(0, $this->amount - $this->discount + $this->fine);
        $this->paid_amount = (float) $this->payments()->sum('amount');

        if ($this->paid_amount <= 0) {
            $this->status = 'unpaid';
        } elseif ($this->paid_amount < $this->net_amount) {
            $this->status = 'partial';
        } else {
            $this->status = 'paid';
        }

        $this->save();
    }
}
