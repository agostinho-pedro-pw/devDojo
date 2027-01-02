<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\SecretaryUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_secretaria_can_access_her_modules_and_sees_only_permitted_navigation(): void
    {
        $user = User::factory()->create(['role' => 'secretaria']);

        $this->actingAs($user)
            ->get(route('enrollments.index'))
            ->assertOk()
            ->assertSee('Inscrição')
            ->assertSee('Matrícula')
            ->assertSee('Pagamentos')
            ->assertSee('Alunos por turma')
            ->assertSee('Pauta virtual')
            ->assertDontSee('Painel Principal')
            ->assertDontSee('Anos Letivos')
            ->assertDontSee('Corpo Docente')
            ->assertDontSee('Utilizadores');
    }

    public function test_secretaria_can_open_each_permitted_area(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'secretaria']));

        foreach ([
            'enrollments.index',
            'registrations.index',
            'payments.index',
            'payments.create',
            'studentsByClass.index',
            'gradeSheet.index',
        ] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }
    }

    public function test_secretaria_is_forbidden_from_the_admin_dashboard(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'secretaria']))
            ->get(route('dashboard'))
            ->assertForbidden();
    }

    #[DataProvider('rolesWithoutAdminAccess')]
    public function test_professors_and_students_are_forbidden_from_admin_routes(string $role): void
    {
        $this->actingAs(User::factory()->create(['role' => $role]))
            ->get(route('academicYears.index'))
            ->assertForbidden();

        $this->get(route('enrollments.index'))->assertForbidden();
        $this->get(route('payments.create'))->assertForbidden();
        $this->assertFalse(Route::has('studentsByClass.assign'));
        $this->get(route('dashboard'))->assertForbidden();
        $this->get(route('users.index'))->assertForbidden();

        if ($role === 'aluno') {
            $this->get(route('admin.profile'))->assertOk();
            $this->get('/settings')->assertForbidden();

            return;
        }

        $this->get(route('admin.profile'))
            ->assertOk()
            ->assertDontSee('Utilizadores')
            ->assertDontSee('Inscrição');
    }

    public static function rolesWithoutAdminAccess(): array
    {
        return [
            'professor' => ['professor'],
            'aluno' => ['aluno'],
        ];
    }

    public function test_admin_sees_all_modules_and_can_open_user_management(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('Utilizadores')
            ->assertSee('Gestão Académica')
            ->assertSee('Corpo Docente');
    }

    public function test_secretary_seeder_creates_the_requested_credentials(): void
    {
        $this->seed(SecretaryUserSeeder::class);

        $user = User::where('username', 'secretaria@sgschool.com')->firstOrFail();

        $this->assertSame('secretaria', $user->role);
        $this->assertTrue(Hash::check('Secretaria@2026', $user->password));
    }
}
