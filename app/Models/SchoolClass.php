<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
}
