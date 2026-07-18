<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One weekly class period. Slots are checked against each other so the
 * same teacher, room or group of students can never be booked twice.
 */
class RoutineSlot extends Model
{
    protected $fillable = [
        'academic_class_id', 'batch_id', 'subject_id', 'teacher_id',
        'day_of_week', 'start_time', 'end_time', 'room', 'note', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'day_of_week' => 'integer',
    ];

    /** 0 = Sunday … 6 = Saturday, matching Carbon's dayOfWeek. */
    public const DAYS = [
        0 => 'Sunday',
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
    ];

    /** The Bangladeshi week runs Saturday → Friday. */
    public const WEEK_ORDER = [6, 0, 1, 2, 3, 4, 5];

    public function academicClass(): BelongsTo
    {
        return $this->belongsTo(AcademicClass::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function dayName(): string
    {
        return self::DAYS[$this->day_of_week] ?? '-';
    }

    /** Normalise 'H:i' or 'H:i:s' to 'H:i:s' so time comparisons are exact. */
    public static function normalizeTime(?string $time): ?string
    {
        return $time ? Carbon::parse($time)->format('H:i:s') : null;
    }

    public function startLabel(): string
    {
        return Carbon::parse($this->start_time)->format('g:i A');
    }

    public function endLabel(): string
    {
        return Carbon::parse($this->end_time)->format('g:i A');
    }

    public function timeLabel(): string
    {
        return $this->startLabel().' – '.$this->endLabel();
    }

    /** Stable key used to bucket slots into rows of the weekly grid. */
    public function periodKey(): string
    {
        return self::normalizeTime($this->start_time).'|'.self::normalizeTime($this->end_time);
    }

    /**
     * Every existing slot that would clash with the given slot data.
     *
     * A clash needs an overlap on the same weekday plus a shared resource:
     * the same teacher, the same room, or the same group of students.
     *
     * @param  array<string, mixed>  $data
     * @return \Illuminate\Support\Collection<int, array{slot: self, reasons: string[]}>
     */
    public static function conflictsFor(array $data, ?int $ignoreId = null): \Illuminate\Support\Collection
    {
        $start = self::normalizeTime($data['start_time'] ?? null);
        $end = self::normalizeTime($data['end_time'] ?? null);

        if (! $start || ! $end || $start >= $end) {
            return collect();
        }

        /** @var Collection<int, self> $candidates */
        $candidates = static::with(['academicClass', 'batch', 'subject', 'teacher'])
            ->where('is_active', true)
            ->where('day_of_week', $data['day_of_week'])
            ->where('start_time', '<', $end)      // half-open overlap: back-to-back
            ->where('end_time', '>', $start)      // periods do NOT clash
            ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
            ->get();

        return $candidates->map(function (self $slot) use ($data) {
            $reasons = [];

            if (! empty($data['teacher_id']) && (int) $slot->teacher_id === (int) $data['teacher_id']) {
                $reasons[] = 'teacher';
            }

            if (! empty($data['room']) && strcasecmp((string) $slot->room, (string) $data['room']) === 0) {
                $reasons[] = 'room';
            }

            // Same class counts as a student clash unless both sides name a
            // different batch — parallel batches of one class may run at once.
            if ((int) $slot->academic_class_id === (int) ($data['academic_class_id'] ?? 0)) {
                $newBatch = $data['batch_id'] ?? null;
                if (! $newBatch || ! $slot->batch_id || (int) $slot->batch_id === (int) $newBatch) {
                    $reasons[] = 'batch';
                }
            }

            return $reasons ? ['slot' => $slot, 'reasons' => $reasons] : null;
        })->filter()->values();
    }

    /**
     * Scan the whole timetable for clashes that already exist — useful after
     * a bulk import or when slots were edited around each other.
     *
     * @return \Illuminate\Support\Collection<int, array{a: self, b: self, reasons: string[]}>
     */
    public static function auditConflicts(): \Illuminate\Support\Collection
    {
        $slots = static::with(['academicClass', 'batch', 'subject', 'teacher'])
            ->where('is_active', true)->get();

        $found = collect();

        foreach ($slots as $slot) {
            $clashes = self::conflictsFor($slot->toArray(), $slot->id);

            foreach ($clashes as $clash) {
                // Record each unordered pair once.
                if ($slot->id < $clash['slot']->id) {
                    $found->push(['a' => $slot, 'b' => $clash['slot'], 'reasons' => $clash['reasons']]);
                }
            }
        }

        return $found;
    }
}
