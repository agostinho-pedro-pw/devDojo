<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Registration extends Model
{
    use HasFactory;
    use SoftDeletes;

    // Campos que o controller pode guardar ou atualizar.
    protected $fillable = [
        'fullName',
        'studentId',
        'departmentId',
        'academicYearId',
        'dateOfBirth',
        'phone',
        'parentPhone',
        'email',
        'gender',
        'courseId',
        'schoolClassId',
        'roomId',
        'period',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'courseId', 'id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'departmentId', 'department_id');
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'schoolClassId', 'id');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'roomId', 'room_id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class, 'academicYearId', 'id');
    }

    // Converte a data de nascimento para um objeto de data do Laravel.
    protected function casts(): array
    {
        return [
            'dateOfBirth' => 'date',
        ];
    }
}
