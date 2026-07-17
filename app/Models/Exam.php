<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    protected $fillable = [
        'name', 'name_bn', 'type', 'academic_class_id', 'batch_id',
        'exam_date', 'description', 'is_published', 'marks_sms_sent', 'created_by',
    ];

    protected $casts = [
        'exam_date' => 'date',
        'is_published' => 'boolean',
        'marks_sms_sent' => 'boolean',
    ];

    public const TYPES = ['quiz', 'class_test', 'term', 'final'];

    public function academicClass(): BelongsTo
    {
        return $this->belongsTo(AcademicClass::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function examSubjects(): HasMany
    {
        return $this->hasMany(ExamSubject::class);
    }

    public function marks(): HasMany
    {
        return $this->hasMany(Mark::class);
    }

    public function localizedName(): string
    {
        return app()->getLocale() === 'bn' && $this->name_bn ? $this->name_bn : $this->name;
    }

    public function bnName(): string
    {
        return $this->name_bn ?: $this->name;
    }

    /** A single-subject quiz/test drives the marks-SMS feature. */
    public function isQuiz(): bool
    {
        return in_array($this->type, ['quiz', 'class_test']);
    }

    /** Term/final exams produce a multi-subject report card. */
    public function isReportCardExam(): bool
    {
        return in_array($this->type, ['term', 'final']);
    }
}
