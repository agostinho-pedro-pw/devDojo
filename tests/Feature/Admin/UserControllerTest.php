<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Mockery;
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

    public function test_user_pagination_keeps_search_and_resets_to_first_page_for_a_new_search(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        foreach (range(1, 11) as $number) {
            User::factory()->create([
                'name' => 'Pesquisa '.$number,
                'username' => 'pesquisa'.$number.'@sgschool.com',
            ]);
        }

        $response = $this->actingAs($admin)->get(route('users.index', [
            'search' => 'Pesquisa',
            'page' => 2,
        ]));

        $response->assertOk()
            ->assertSee('Mostrando 11 de 11')
            ->assertSee('search=Pesquisa', false)
            ->assertViewHas('users', fn ($users): bool => $users->currentPage() === 2
                && $users->total() === 11);

        $this->get(route('users.index', ['search' => 'Pesquisa']))
            ->assertOk()
            ->assertViewHas('users', fn ($users): bool => $users->currentPage() === 1);

        $this->get(route('users.index', ['search' => 'Pesquisa 0']))
            ->assertOk()
            ->assertDontSee('A mostrar')
            ->assertDontSee('Anterior')
            ->assertDontSee('Seguinte');
    }

    public function test_users_pdf_streams_all_matching_records_not_only_the_current_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        foreach (range(1, 12) as $number) {
            User::factory()->create([
                'name' => 'Exportação '.$number,
                'username' => 'exportacao'.$number.'@sgschool.com',
            ]);
        }

        $pdf = Mockery::mock(\Barryvdh\DomPDF\PDF::class);
        $pdf->shouldReceive('setPaper')->once()->with('A4', 'portrait')->andReturnSelf();
        $pdf->shouldReceive('stream')->once()->with('listar-utilizadores.pdf')
            ->andReturn(new Response('%PDF-teste', 200, ['Content-Type' => 'application/pdf']));
        Pdf::shouldReceive('loadView')
            ->once()
            ->with('pdf.table', Mockery::on(fn (array $data): bool => count($data['rows']) === 12
                && $data['filters'] === ['Pesquisa' => 'Exportação']))
            ->andReturn($pdf);

        $this->actingAs($admin)
            ->get(route('users.pdf', ['search' => 'Exportação']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertSee('%PDF-teste');
    }

    public function test_users_pdf_streams_as_an_inline_pdf_document(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('users.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'inline; filename=listar-utilizadores.pdf');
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
