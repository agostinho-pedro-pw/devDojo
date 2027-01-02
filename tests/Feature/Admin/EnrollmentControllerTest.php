<?php

namespace Tests\Feature\Admin;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Mockery;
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

    public function test_payment_status_filter_ignores_non_inscription_payments(): void
    {
        $academicYear = AcademicYear::create(['designation' => '2026/2027']);
        $enrollment = Enrollment::create([
            'fullName' => 'Candidatura com outro pagamento',
            'gender' => 'Masculino',
            'academic_year_id' => $academicYear->id,
        ]);
        $enrollment->payment()->update([
            'status' => 'pago',
            'type' => Payment::TYPE_TUITION,
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('enrollments.index', ['paymentStatus' => 'pago']))
            ->assertOk()
            ->assertViewHas('enrollments', fn ($enrollments): bool => $enrollments->total() === 0);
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
            ->assertSee('Pesquisa 11')
            ->assertDontSee('Pesquisa 01')
            ->assertSeeInOrder([
                '<td class="text-center text-nowrap py-2">',
                '11',
                '</td>',
            ], false)
            ->assertViewHas('enrollments', fn ($enrollments): bool => $enrollments->currentPage() === 2
                && $enrollments->total() === 11
                && str_contains($enrollments->previousPageUrl(), 'course_id='.$course->id)
                && str_contains($enrollments->previousPageUrl(), 'search=Pesquisa'));
    }

    public function test_enrollments_pdf_includes_every_record_matching_its_filters(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $course = Course::factory()->create(['courseName' => 'PDF Informática']);
        $academicYear = AcademicYear::create(['designation' => '2026/2027']);

        foreach (range(1, 12) as $number) {
            Enrollment::factory()->create([
                'fullName' => 'Exportação '.$number,
                'course_id' => $course->id,
                'academic_year_id' => $academicYear->id,
                'status' => Enrollment::PENDING_STATUS,
            ]);
        }

        $expectedNames = array_map(
            fn (int $number): string => 'Exportação '.$number,
            [1, 10, 11, 12, 2, 3, 4, 5, 6, 7, 8, 9]
        );
        $pdf = Mockery::mock(\Barryvdh\DomPDF\PDF::class);
        $pdf->shouldReceive('setPaper')->once()->with('A4', 'landscape')->andReturnSelf();
        $pdf->shouldReceive('stream')->once()->with('candidaturas-submetidas.pdf')
            ->andReturn(new Response('%PDF-teste', 200, ['Content-Type' => 'application/pdf']));
        Pdf::shouldReceive('loadView')
            ->once()
            ->with('pdf.table', Mockery::on(fn (array $data): bool => count($data['rows']) === 12
                && $data['columns'][0] === 'N.º'
                && array_column($data['rows'], 0) === range(1, 12)
                && array_column($data['rows'], 2) === $expectedNames
                && $data['filters'] === [
                    'Curso' => 'PDF Informática',
                    'Estado da inscrição' => 'Pendente',
                    'Pagamento' => 'Não pago',
                    'Pesquisa' => 'Exportação',
                ]))
            ->andReturn($pdf);

        $this->actingAs($admin)
            ->get(route('enrollments.pdf', [
                'course_id' => $course->id,
                'status' => Enrollment::PENDING_STATUS,
                'paymentStatus' => 'naoPago',
                'search' => 'Exportação',
            ]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertSee('%PDF-teste');
    }
}
