<?php

namespace Tests\Feature\Admin;

use App\Models\AcademicYear;
use App\Models\Course;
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

    public function test_enrollment_search_and_course_filter_are_kept_across_pages(): void
    {
        $admin = User::factory()->create();
        $course = Course::factory()->create();
        $academicYear = AcademicYear::create(['designation' => '2026/2027']);

        foreach (range(1, 11) as $number) {
            Enrollment::factory()->create([
                'fullName' => sprintf('Pesquisa %02d', $number),
                'course_id' => $course->id,
                'academic_year_id' => $academicYear->id,
            ]);
        }

        $response = $this->actingAs($admin)->get(route('enrollments.index', [
            'course_id' => $course->id,
            'search' => 'Pesquisa',
            'page' => 2,
        ]));

        $response->assertOk()
            ->assertSee('Mostrando 11 de 11')
            ->assertSee('Pesquisa 01')
            ->assertDontSee('Pesquisa 11')
            ->assertViewHas('enrollments', fn ($enrollments): bool => $enrollments->currentPage() === 2
                && $enrollments->total() === 11
                && str_contains($enrollments->previousPageUrl(), 'course_id='.$course->id)
                && str_contains($enrollments->previousPageUrl(), 'search=Pesquisa'));
    }
}
