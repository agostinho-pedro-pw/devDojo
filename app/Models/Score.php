<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Score extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'teaching_assignment_id',
        'trimester',
        'mac',
        'npt',
    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function teachingAssignment(): BelongsTo
    {
        return $this->belongsTo(TeachingAssignment::class);
    }

    // Fórmula trimestral: confirmar com a escola se a média é (MAC + NPT) / 2.
    public function trimesterAverage(): float
    {
        return ((float) $this->mac + (float) $this->npt) / 2;
    }
}
