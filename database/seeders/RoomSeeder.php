<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Cria salas suficientes para as turmas dos cinco cursos.
     */
    public function run(): void
    {
        for ($number = 1; $number <= 15; $number++) {
            Room::factory()->create([
                'designation' => sprintf('Sala %02d', $number),
                'capacity' => 35,
            ]);
        }
    }
}
