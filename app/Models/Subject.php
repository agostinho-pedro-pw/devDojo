<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    protected $fillable = [
        'name',
        'description',
        'code',
    ];

    public function professors(): HasMany
    {
        return $this->hasMany(Professor::class, 'subject_id');
    }
}
