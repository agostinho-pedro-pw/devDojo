<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    protected $fillable = [
        'courseCode',
        'courseName',
        'department_id',
        'courseDescription',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id', 'department_id');
    }

    public function schoolClasses(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'course_id', 'id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'courseId', 'id');
    }
}
