<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    // Chave primária da tabela rooms
    protected $primaryKey = 'room_id';

    public function schoolClasses(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'room_id', 'room_id');
    }

    protected $fillable = [
        'designation',
        'capacity',
    ];
}
