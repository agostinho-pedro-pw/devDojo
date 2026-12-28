<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SchoolClass extends Model
{
    use HasFactory;

    protected $fillable = [
        'className',
        'course_id',
        'period',
        'room_id',
        'class_level_id',
        'academic_year_id',
    ];

    // Cada turma pertence a um curso.
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'room_id', 'room_id');
    }

    public function classLevel(): BelongsTo
    {
        return $this->belongsTo(
            ClassLevel::class,
            'class_level_id',
            'classLevelId'
        );
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'schoolClassId', 'id');
    }

    public function yearResults(): HasMany
    {
        return $this->hasMany(YearResult::class, 'school_class_id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function assignRegistration(Registration $registration): void
    {
        DB::transaction(function () use ($registration): void {
            $schoolClass = self::query()
                ->with('room')
                ->lockForUpdate()
                ->findOrFail($this->getKey());
            $registration = Registration::query()
                ->lockForUpdate()
                ->findOrFail($registration->getKey());

            if ((int) $registration->academic_year_id !== (int) $schoolClass->academic_year_id) {
                throw ValidationException::withMessages([
                    'schoolClassId' => 'O aluno e a turma devem pertencer ao mesmo ano letivo.',
                ]);
            }

            if ((int) $registration->schoolClassId === (int) $schoolClass->id) {
                $registration->update([
                    'courseId' => $schoolClass->course_id,
                    'academic_year_id' => $schoolClass->academic_year_id,
                    'period' => $schoolClass->period,
                ]);

                return;
            }

            $capacity = (int) ($schoolClass->room?->capacity ?? 0);
            $registeredCount = $schoolClass->registrations()
                ->where('academic_year_id', $schoolClass->academic_year_id)
                ->count();

            if ($capacity <= 0 || $registeredCount >= $capacity) {
                throw ValidationException::withMessages([
                    'schoolClassId' => 'A turma selecionada não tem vagas disponíveis.',
                ]);
            }

            $registration->update([
                'schoolClassId' => $schoolClass->id,
                'courseId' => $schoolClass->course_id,
                'academic_year_id' => $schoolClass->academic_year_id,
                'period' => $schoolClass->period,
            ]);
        });
    }
}
