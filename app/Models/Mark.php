<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mark extends Model
{
    protected $fillable = [
        'exam_id', 'exam_subject_id', 'student_id',
        'obtained_marks', 'is_absent', 'grade', 'gpa_point', 'remark',
    ];

    protected $casts = [
        'obtained_marks' => 'decimal:2',
        'gpa_point' => 'decimal:2',
        'is_absent' => 'boolean',
    ];

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function examSubject(): BelongsTo
    {
        return $this->belongsTo(ExamSubject::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
