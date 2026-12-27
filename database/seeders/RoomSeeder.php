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
        Room::query()->updateOrCreate(
            ['designation' => 'Sala 01'],
            Room::factory()->make([
                'designation' => 'Sala 01',
                'capacity' => 35,
            ])->getAttributes()
        );
    }
}
