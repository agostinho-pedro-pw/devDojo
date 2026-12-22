<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    /**
     * Cria as inscrições de teste.
     */
    public function run(): void
    {
        // Cria somente inscrições e evita os eventos que geram outros registos.
        Enrollment::withoutEvents(function (): void {
            Enrollment::factory()->count(20)->create();
        });
    }
}
