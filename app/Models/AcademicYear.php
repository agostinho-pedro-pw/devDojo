<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicYear extends Model
{
    use HasFactory;

    // Campos que podem ser preenchidos pelos formulários.
    protected $fillable = [
        'designation',
    ];

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'academicYearId', 'id');
    }
}
