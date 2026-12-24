<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Cria disciplinas técnicas adequadas a cada curso.
     */
    public function run(): void
    {
        $subjects = [
            'INF' => [
                ['PROG', 'Programação'],
                ['BD', 'Bases de Dados'],
                ['RED', 'Redes de Computadores'],
            ],
            'CG' => [
                ['CONT', 'Contabilidade Geral'],
                ['GF', 'Gestão Financeira'],
                ['FISC', 'Fiscalidade'],
            ],
            'ENF' => [
                ['ANAT', 'Anatomia e Fisiologia'],
                ['ENFG', 'Enfermagem Geral'],
                ['SP', 'Saúde Pública'],
            ],
            'AC' => [
                ['HEM', 'Hematologia'],
                ['BIOQ', 'Bioquímica'],
                ['MICRO', 'Microbiologia'],
            ],
            'ELE' => [
                ['CIRC', 'Circuitos Eléctricos'],
                ['INST', 'Instalações Eléctricas'],
                ['MAQ', 'Máquinas Eléctricas'],
            ],
        ];

        foreach ($subjects as $courseCode => $courseSubjects) {
            foreach ($courseSubjects as [$subjectCode, $name]) {
                Subject::factory()->create([
                    'name' => $name,
                    'code' => $courseCode.'-'.$subjectCode,
                    'description' => 'Disciplina do curso de '.$courseCode.'.',
                ]);
            }
        }
    }
}
