<?php

namespace Tests\Feature\Admin;

use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_application_status_filter_only_shows_pending_and_approved(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('enrollments.index'))
            ->assertOk()
            ->assertViewHas('statusOptions', [
                '' => 'Estado',
                Enrollment::PENDING_STATUS => Enrollment::PENDING_STATUS,
                Enrollment::APPROVED_STATUS => Enrollment::APPROVED_STATUS,
            ])
            ->assertSee('Pendente')
            ->assertSee('Aprovado')
            ->assertDontSee('Aceite');
    }
}
