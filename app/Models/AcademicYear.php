<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicYear extends Model
{
    // Campos que podem ser preenchidos pelos formulários.
    protected $fillable = [
        'designation',
        'start_date',
        'end_date',
    ];

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'academicYearId', 'id');
    }
}
