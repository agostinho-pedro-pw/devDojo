<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Professor extends Model
{
    protected $fillable = [
        'subject_id',
        'fullName',
        'employeeNumber',
        'idCard',
        'phone',
        'email',
        'address',
        'status',
        'observation',
        'photoPath',
    ];

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }
}
