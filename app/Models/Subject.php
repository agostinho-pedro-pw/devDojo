<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    use HasFactory;

    public const CATALOG = [
        'Língua Portuguesa' => 'LP',
        'Língua Inglesa' => 'ING',
        'Língua Francesa' => 'FRA',
        'Matemática' => 'MAT',
        'Física' => 'FÍS',
        'Química' => 'QUÍ',
        'Biologia' => 'BIO',
        'Educação Física' => 'EF',
        'Formação de Atitudes Integradoras' => 'FAI',
        'Empreendedorismo' => 'EMP',
        'Programação' => 'PRO',
        'Bases de Dados' => 'BD',
        'Redes de Computadores' => 'RC',
        'Anatomia' => 'ANA',
        'Enfermagem Geral' => 'EG',
        'Saúde Pública' => 'SP',
        'Microbiologia' => 'MIC',
        'Economia' => 'ECO',
        'Gestão' => 'GES',
        'Contabilidade' => 'CON',
        'Gestão Financeira' => 'GF',
        'Electrotecnia' => 'ELT',
        'Desenho Técnico' => 'DT',
        'Organização e Gestão Industrial' => 'OGI',
    ];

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
