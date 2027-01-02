<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    public const TYPE_INSCRIPTION = 'Inscrição';

    public const TYPE_TUITION = 'Propina';

    protected $fillable = [
        'enrollment_id',
        'registration_id',
        'academic_year_id',
        'type',
        'amount',
        'method',
        'payment_month',
        'status',
        'paidAt',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_month' => 'integer',
            'paidAt' => 'datetime',
        ];
    }

    public function scopeInscription(Builder $query): Builder
    {
        return $query->where(function (Builder $query): void {
            $query->where('type', self::TYPE_INSCRIPTION)
                ->orWhereNull('type');
        });
    }

    public function paymentMonthLabel(): ?string
    {
        return $this->payment_month === null
            ? null
            : config('payments.months')[$this->payment_month] ?? null;
    }

    public function receiptNumber(): ?string
    {
        $date = $this->paidAt ?? $this->created_at;

        return $date
            ? sprintf('REC-%03d-%s', $this->id, $date->format('y'))
            : null;
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class)->withTrashed();
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class)->withTrashed();
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
