<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use Illuminate\Database\Seeder;

class AcademicYearSeeder extends Seeder
{
    /**
     * Cria anos lectivos próximos do ano actual.
     */
    public function run(): void
    {
        foreach (['2025/2026', '2026/2027'] as $designation) {
            AcademicYear::factory()->create(['designation' => $designation]);
        }
    }
}
