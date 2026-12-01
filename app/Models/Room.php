<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SchoolClass;

class Room extends Model
{
    protected $primaryKey = 'room_id';

    protected $fillable = [
        'designation',
        'capacity',
    ];

    public function schoolClasses()
    {
        return $this->hasMany(SchoolClass::class, 'room_id', 'room_id');
    }
}
