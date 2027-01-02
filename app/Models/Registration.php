<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use RuntimeException;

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
        'enrollment_id',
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

    public static function nextStudentId(): string
    {
        $year = now()->format('y');
        $lastNumber = static::withTrashed()
            ->where('studentId', 'like', 'AL-%'.$year)
            ->pluck('studentId')
            ->map(function (string $studentId) use ($year): ?int {
                if (preg_match('/^AL-(\d{3})'.preg_quote($year, '/').'$/', $studentId, $matches) !== 1) {
                    return null;
                }

                return (int) $matches[1];
            })
            ->filter()
            ->max() ?? 0;

        if ($lastNumber >= 999) {
            throw new RuntimeException('Não existem números de estudante disponíveis para este ano.');
        }

        return sprintf('AL-%03d%s', $lastNumber + 1, $year);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'courseId', 'id');
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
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
