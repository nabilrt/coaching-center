<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = ['name', 'min_percentage', 'max_percentage', 'gpa_point', 'remark'];

    protected $casts = [
        'min_percentage' => 'decimal:2',
        'max_percentage' => 'decimal:2',
        'gpa_point' => 'decimal:2',
    ];

    /**
     * Resolve a grade (name + gpa) for a given percentage.
     */
    public static function forPercentage(float $percentage): ?self
    {
        return static::where('min_percentage', '<=', $percentage)
            ->where('max_percentage', '>=', $percentage)
            ->orderByDesc('min_percentage')
            ->first();
    }
}
