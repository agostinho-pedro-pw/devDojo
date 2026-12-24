<?php

namespace App\Models;

use Database\Factories\AttendanceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    public const ABSENCE_LIMIT = 15;

    /** @use HasFactory<AttendanceFactory> */
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'teaching_assignment_id',
        'date',
        'justified',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'justified' => 'boolean',
        ];
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function teachingAssignment(): BelongsTo
    {
        return $this->belongsTo(TeachingAssignment::class);
    }
}
