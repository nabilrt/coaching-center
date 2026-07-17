<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'student_id', 'name', 'name_bn', 'roll', 'academic_class_id', 'batch_id',
        'gender', 'dob', 'blood_group', 'phone',
        'guardian_name', 'guardian_name_bn', 'guardian_relation',
        'guardian_phone', 'guardian_phone_alt',
        'address', 'admission_date', 'monthly_fee', 'photo', 'status', 'notes',
    ];

    protected $casts = [
        'dob' => 'date',
        'admission_date' => 'date',
        'monthly_fee' => 'decimal:2',
    ];

    public function academicClass(): BelongsTo
    {
        return $this->belongsTo(AcademicClass::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function marks(): HasMany
    {
        return $this->hasMany(Mark::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function localizedName(): string
    {
        return app()->getLocale() === 'bn' && $this->name_bn ? $this->name_bn : $this->name;
    }

    /** Bangla name for SMS (always prefers Bangla, ignores UI locale). */
    public function bnName(): string
    {
        return $this->name_bn ?: $this->name;
    }

    /** Generate the next sequential student code, e.g. STD-2025-0007. */
    public static function generateStudentId(): string
    {
        $year = now()->format('Y');
        $prefix = 'STD-'.$year.'-';

        $last = static::where('student_id', 'like', $prefix.'%')
            ->orderByDesc('student_id')->value('student_id');

        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    /** Effective monthly fee (student override or class default). */
    public function effectiveMonthlyFee(): float
    {
        return (float) ($this->monthly_fee ?? $this->academicClass?->monthly_fee ?? 0);
    }

    public function totalDue(): float
    {
        return (float) $this->invoices()
            ->whereIn('status', ['unpaid', 'partial'])
            ->selectRaw('COALESCE(SUM(net_amount - paid_amount), 0) as due')
            ->value('due');
    }
}
