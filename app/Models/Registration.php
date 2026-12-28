<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Registration extends Model
{
    // valores contantes do osistema
    public const GENDERS = [
        'Masculino' => 'Homem',
        'Feminino' => 'Mulher',
    ];

    public const SHIFTS = [
        'manha' => 'Manhã',
        'tarde' => 'Tarde',
        'noite' => 'Noite',
    ];

    use HasFactory;
    use SoftDeletes;

    // Campos que o controller pode guardar ou atualizar.
    protected $fillable = [
        'fullName',
        'user_id',
        'studentId',
        'dateOfBirth',
        'idCard',
        'phone',
        'email',
        'gender',
        'courseId',
        'schoolClassId',
        'academic_year_id',
        'period',
        'observation',
        'photoPath',
        'fatherName',
        'motherName',
        'guardianPhone',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'courseId', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'schoolClassId', 'id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class);
    }

    public function yearResults(): HasMany
    {
        return $this->hasMany(YearResult::class);
    }

    // Converte a data de nascimento para um objeto de data do Laravel.
    protected function casts(): array
    {
        return [
            'dateOfBirth' => 'date',
        ];
    }
}
