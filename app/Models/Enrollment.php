<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Enrollment extends Model
{
    use HasFactory;
    use SoftDeletes; // usado para o backup dos dados na BD

    public const PENDING_STATUS = 'pendente';

    public const PENDING_STATUSES = [self::PENDING_STATUS];

    public const APPROVED_STATUS = 'aprovado';

    public const STATUS_OPTIONS = [
        '' => 'Estado',
        self::PENDING_STATUS => self::PENDING_STATUS,
        self::APPROVED_STATUS => self::APPROVED_STATUS,
    ];

    protected $fillable = [
        'fullName',
        'dateOfBirth',
        'phone',
        'email',
        'idCard',
        'gender',
        'course_id',
        'courseId2',
        'courseId3',
        'academic_year_id',
        'status',
        'idPath', // armazena o caminho do BI
        'certificatePath', // armazena o caminho do certificado
    ];

    // transforma estes campos em objetos, não em simples strings
    protected function casts(): array
    {
        return [
            'dateOfBirth' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (Enrollment $enrollment): void {
            if ($enrollment->enrollmentCode === null) {
                $enrollment->enrollmentCode = self::generateEnrollmentCode((int) $enrollment->getKey());
                $enrollment->save();
            }

            $enrollment->payment()->create([
                'status' => 'naoPago',
            ]);
        });
    }

    public static function generateEnrollmentCode(int $sequence, ?DateTimeInterface $issuedAt = null): string
    {
        return sprintf('CAND-%03d%s', $sequence, ($issuedAt ?? now())->format('y'));
    }

    // filtra por estado
    public function scopeStatus($query, $status)
    {
        return $query->when($status, fn ($q) => $q->whereIn(
            'status',
            $status === self::PENDING_STATUS ? self::PENDING_STATUSES : [$status]
        ));
    }

    // Os relacionamentos entre os diferentes cursos
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function course2()
    {
        return $this->belongsTo(Course::class, 'courseId2');
    }

    public function course3()
    {
        return $this->belongsTo(Course::class, 'courseId3');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class)->inscription();
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }
}
