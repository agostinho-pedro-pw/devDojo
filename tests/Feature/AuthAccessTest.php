<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_standalone_and_shows_the_site_link(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Voltar ao site')
            ->assertDontSee('id="navmenu"', false);
    }

    public function test_guest_is_redirected_from_admin_routes_to_login(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_user_can_sign_in_with_email_stored_in_username(): void
    {
        $user = User::factory()->create([
            'name' => 'Administrador',
            'username' => 'admin@sgschool.com',
            'password' => 'Admin@2026',
        ]);

        $this->post(route('login.store'), [
            'email' => 'admin@sgschool.com',
            'password' => 'Admin@2026',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_secretaria_sign_in_redirects_to_an_allowed_page(): void
    {
        User::factory()->create([
            'username' => 'secretaria@sgschool.com',
            'role' => 'secretaria',
            'password' => 'Secretaria@2026',
        ]);

        $this->post(route('login.store'), [
            'email' => 'secretaria@sgschool.com',
            'password' => 'Secretaria@2026',
        ])->assertRedirect(route('enrollments.index'));
    }

    public function test_professor_sign_in_redirects_to_own_classes(): void
    {
        User::factory()->create([
            'username' => 'professor@sgschool.com',
            'role' => 'professor',
            'password' => 'Professor@2026',
        ]);

        $this->post(route('login.store'), [
            'email' => 'professor@sgschool.com',
            'password' => 'Professor@2026',
        ])->assertRedirect(route('professor.portal.index'));
    }

    public function test_student_sign_in_redirects_to_the_student_portal(): void
    {
        User::factory()->create([
            'username' => 'aluno@sgschool.com',
            'role' => 'aluno',
            'password' => 'Aluno@2026',
        ]);

        $this->post(route('login.store'), [
            'email' => 'aluno@sgschool.com',
            'password' => 'Aluno@2026',
        ])->assertRedirect(route('student.portal.profile'));
    }

    public function test_admin_seeder_creates_the_requested_credentials(): void
    {
        $this->seed(AdminUserSeeder::class);

        $user = User::where('username', 'admin@sgschool.com')->firstOrFail();

        $this->assertSame('Administrador', $user->name);
        $this->assertTrue(Hash::check('Admin@2026', $user->password));
    }

    public function test_account_pages_show_the_authenticated_users_name_and_initials(): void
    {
        $user = User::factory()->create([
            'name' => 'Administrador da Escola',
            'username' => 'admin@sgschool.com',
        ]);

        $this->actingAs($user)
            ->get(route('admin.profile'))
            ->assertOk()
            ->assertSee('Administrador da Escola')
            ->assertSee('admin@sgschool.com')
            ->assertSee('>AE</span>', false)
            ->assertSee('Definições')
            ->assertSee('Ajuda');

        $this->get(route('admin.settings'))->assertOk()->assertSee('Alterar palavra-passe');
        $this->get(route('admin.help'))->assertOk()->assertSee('contacte o administrador');
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $this->post(route('login.store'), [
            'email' => 'admin@sgschool.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_change_password_and_log_out(): void
    {
        $user = User::factory()->create([
            'username' => 'admin@sgschool.com',
            'password' => 'Admin@2026',
        ]);

        $this->actingAs($user)
            ->post(route('admin.settings.password'), [
                'current_password' => 'Admin@2026',
                'password' => 'NovaSenha@2026',
                'password_confirmation' => 'NovaSenha@2026',
            ])
            ->assertRedirect();

        $this->assertTrue(Hash::check('NovaSenha@2026', $user->fresh()->password));

        $this->post(route('logout'))
            ->assertRedirect(route('homePage'));

        $this->assertGuest();
    }

    public function test_password_change_rejects_an_incorrect_current_password(): void
    {
        $user = User::factory()->create([
            'username' => 'admin@sgschool.com',
            'password' => 'Admin@2026',
        ]);

        $this->actingAs($user)
            ->post(route('admin.settings.password'), [
                'current_password' => 'wrong-password',
                'password' => 'NovaSenha@2026',
                'password_confirmation' => 'NovaSenha@2026',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('Admin@2026', $user->fresh()->password));
    }
}
