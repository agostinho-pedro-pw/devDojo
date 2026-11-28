<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Enrollment extends Model
{
    use SoftDeletes; // usado para o backup dos dados na BD
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    protected $fillable = [
        'fullName',
        'dateOfBirth',
        'phone',
        'email',
        'gender',
        'course_id',
        'applicationDate', //obter a data actual
        'status',
        'idPath', // armazena o caminho do BI
        'certificatePath', // armazena o caminho do certificado

    ];
    // transforma esses campos em objectos , não simples campos string!!
    protected function casts(): array
    {
        return [
            'dateOfBirth' => 'date',
            'applicationDate' => 'date',
        ];
    }
}
