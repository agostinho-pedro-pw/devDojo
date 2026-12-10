<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Enrollment extends Model
{
    public const PENDING_STATUSES = ['pendente', 'pedente'];

    public const ACCEPTED_STATUS = 'Aceite';

    use SoftDeletes; // usado para o backup dos dados na BD

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function course2()
    {
        return $this->belongsTo(Course::class, 'courseId2');
    }

    public function course3()
    {
        return $this->belongsTo(Course::class, 'courseId3');
    }

    protected $fillable = [
        'fullName',
        'dateOfBirth',
        'phone',
        'email',
        'idCard',
        'gender',
        'course_id',
        'courseId2',
        'courseId3',
        'status',
        'idPath', // armazena o caminho do BI
        'certificatePath', // armazena o caminho do certificado
    ];

    // transforma estes campos em objetos, não em simples strings
    protected function casts(): array
    {
        return [
            'dateOfBirth' => 'date',
        ];
    }
}
