<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteEnrollmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_form_lists_academic_years_and_preselects_the_latest(): void
    {
        AcademicYear::create(['designation' => '2025/2026']);
        $activeAcademicYear = AcademicYear::create(['designation' => '2026/2027']);

        $response = $this->get(route('enrollmentsWeb.create'));

        $response->assertOk()
            ->assertSee('2025/2026')
            ->assertSee('2026/2027');

        $this->assertMatchesRegularExpression(
            '/<option value="'.$activeAcademicYear->id.'"[^>]*selected/',
            $response->getContent()
        );
    }

    public function test_public_enrollment_requires_a_valid_academic_year(): void
    {
        $this->from(route('enrollmentsWeb.create'))
            ->post(route('enrollmentsWeb.store'), [])
            ->assertRedirect(route('enrollmentsWeb.create'))
            ->assertSessionHasErrors('academic_year_id');

        $this->assertDatabaseCount('enrollments', 0);
    }

    public function test_public_enrollment_saves_the_academic_year(): void
    {
        $academicYear = AcademicYear::create(['designation' => '2026/2027']);

        $this->post(route('enrollmentsWeb.store'), [
            'academic_year_id' => $academicYear->id,
            'fullName' => 'Candidato de Teste',
            'gender' => 'Masculino',
        ])->assertRedirect(route('enrollmentsWeb.create'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('enrollments', [
            'fullName' => 'Candidato de Teste',
            'academic_year_id' => $academicYear->id,
        ]);
    }
}
