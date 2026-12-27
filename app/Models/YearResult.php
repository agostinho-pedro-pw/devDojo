<?php

namespace App\Models;

use Database\Factories\YearResultFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class YearResult extends Model
{
    /** @use HasFactory<YearResultFactory> */
    use HasFactory;

    public const APPROVED = 'aprovado';

    public const FAILED = 'reprovado';

    public const INCOMPLETE = 'incompleto';

    protected $fillable = [
        'registration_id',
        'academic_year_id',
        'school_class_id',
        'result',
        'confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'confirmed_at' => 'datetime',
        ];
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }
}
