<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicClass extends Model
{
    protected $fillable = [
        'name', 'name_bn', 'numeric_order', 'monthly_fee',
        'admission_fee', 'description', 'is_active',
    ];

    protected $casts = [
        'monthly_fee' => 'decimal:2',
        'admission_fee' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class);
    }

    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function exams(): HasMany
    {
        return $this->hasMany(Exam::class);
    }

    public function localizedName(): string
    {
        return app()->getLocale() === 'bn' && $this->name_bn ? $this->name_bn : $this->name;
    }

    public function bnName(): string
    {
        return $this->name_bn ?: $this->name;
    }
}
