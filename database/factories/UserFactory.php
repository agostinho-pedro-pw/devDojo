<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * Palavra-passe usada por omissão pela factory.
     */
    protected static ?string $password;

    /**
     * Define os dados padrão de um utilizador.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $identity = AngolanStudentIdentity::random();

        return [
            'name' => $identity['fullName'],
            'username' => $identity['email'],
            'role' => 'admin',
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indica que o utilizador ainda não confirmou o endereço associado.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
