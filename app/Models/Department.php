<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    // Chave primária da tabela departments
    protected $primaryKey = 'department_id';

    protected $fillable = [
        'department_name',
        'department_code',
        'description',
    ];

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'department_id', 'department_id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'departmentId', 'department_id');
    }
}
