<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Professor extends Model
{
    protected $fillable = [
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
}
