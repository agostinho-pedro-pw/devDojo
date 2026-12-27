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
        AcademicYear::query()->updateOrCreate(
            ['designation' => '2026/2027'],
            AcademicYear::factory()->make(['designation' => '2026/2027'])->getAttributes()
        );
    }
}
