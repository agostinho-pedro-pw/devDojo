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
        'p1',
        'p2',
        'mac',
    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function teachingAssignment(): BelongsTo
    {
        return $this->belongsTo(TeachingAssignment::class);
    }

    public function trimesterAverage(): ?float
    {
        if ($this->p1 === null || $this->p2 === null || $this->mac === null) {
            return null;
        }

        return ((float) $this->p1 + (float) $this->p2 + (float) $this->mac) / 3;
    }
}
