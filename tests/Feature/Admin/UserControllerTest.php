<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_creates_user_with_initial_password_and_selected_role(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('users.create'))
            ->assertOk()
            ->assertSee('Sgschool@2026')
            ->assertSee('professor');

        $this->post(route('users.store'), [
            'name' => 'Docente de Matemática',
            'username' => 'professor@sgschool.com',
            'role' => 'professor',
        ])
            ->assertRedirect(route('users.index'));

        $user = User::where('username', 'professor@sgschool.com')->firstOrFail();

        $this->assertSame('professor', $user->role);
        $this->assertTrue(Hash::check('Sgschool@2026', $user->password));
    }

    public function test_admin_can_read_update_and_delete_a_user(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin@sgschool.com',
            'role' => 'admin',
        ]);
        $user = User::factory()->create([
            'username' => 'aluno@sgschool.com',
            'role' => 'aluno',
        ]);

        $this->actingAs($admin)
            ->get(route('users.show', $user))
            ->assertOk()
            ->assertSee('aluno@sgschool.com');

        $this->get(route('users.edit', $user))->assertOk();

        $this->put(route('users.update', $user), [
            'name' => 'Aluno Atualizado',
            'username' => 'aluno@sgschool.com',
            'role' => 'professor',
        ])
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Aluno Atualizado',
            'role' => 'professor',
        ]);

        $this->delete(route('users.destroy', $user))
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_admin_does_not_assign_an_unknown_role(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->post(route('users.store'), [
                'name' => 'Docente de Matemática',
                'username' => 'professor@sgschool.com',
                'role' => 'superuser',
            ])
            ->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['username' => 'professor@sgschool.com']);
    }

    public function test_secretaria_cannot_manage_users(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'secretaria']))
            ->get(route('users.index'))
            ->assertForbidden();
    }

    public function test_last_admin_cannot_be_demoted_or_deleted(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin@sgschool.com',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->put(route('users.update', $admin), [
                'name' => $admin->name,
                'username' => $admin->username,
                'role' => 'secretaria',
            ])
            ->assertForbidden();

        $this->delete(route('users.destroy', $admin))->assertForbidden();
    }
}
