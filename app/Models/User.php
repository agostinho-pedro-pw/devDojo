<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/* usado para definir os atributos que podem ser preenchidos em massa e os atributos que devem ser ocultos ao serializar o modelo. */

#[Fillable(['name', 'username', 'role', 'email_verified_at', 'password', 'remember_token'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    public const ROLES = ['admin', 'secretaria', 'professor', 'aluno'];

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function professor(): HasOne
    {
        return $this->hasOne(Professor::class);
    }

    public function registration(): HasOne
    {
        return $this->hasOne(Registration::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
