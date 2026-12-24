<?php

namespace Database\Factories;

use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define uma sala escolar.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'designation' => 'Sala '.fake()->unique()->numerify('##'),
            'capacity' => fake()->numberBetween(25, 40),
        ];
    }
}
