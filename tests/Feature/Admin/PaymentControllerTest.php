<?php

namespace Tests\Feature\Admin;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_search_and_course_filter_are_kept_across_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $course = Course::factory()->create(['courseName' => 'Informática']);
        $academicYear = AcademicYear::create(['designation' => '2026/2027']);

        foreach (range(1, 11) as $number) {
            $enrollment = Enrollment::factory()->create([
                'fullName' => sprintf('Candidatura %02d', $number),
                'course_id' => $course->id,
                'academic_year_id' => $academicYear->id,
            ]);
            $enrollment->payment()->update([
                'status' => 'pago',
                'paidAt' => now(),
            ]);
        }

        $response = $this->actingAs($admin)->get(route('payments.index', [
            'course_id' => $course->id,
            'search' => 'Candidatura',
            'page' => 2,
        ]));

        $response->assertOk()
            ->assertSee('Mostrando 11 de 11')
            ->assertSee('Candidatura 01')
            ->assertDontSee('Candidatura 11')
            ->assertViewHas('enrollments', fn ($enrollments): bool => $enrollments->currentPage() === 2
                && $enrollments->total() === 11
                && str_contains($enrollments->previousPageUrl(), 'course_id='.$course->id)
                && str_contains($enrollments->previousPageUrl(), 'search=Candidatura'));
    }
}
