<?php

namespace Tests\Feature\Admin;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Mockery;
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

    public function test_payments_pdf_includes_every_record_matching_its_filters(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $course = Course::factory()->create(['courseName' => 'PDF Informática']);
        $academicYear = AcademicYear::create(['designation' => '2026/2027']);

        foreach (range(1, 12) as $number) {
            $enrollment = Enrollment::factory()->create([
                'fullName' => 'Exportação '.$number,
                'course_id' => $course->id,
                'academic_year_id' => $academicYear->id,
            ]);
            $enrollment->payment()->update([
                'status' => 'pago',
                'paidAt' => now(),
            ]);
        }

        $pdf = Mockery::mock(\Barryvdh\DomPDF\PDF::class);
        $pdf->shouldReceive('setPaper')->once()->with('A4', 'landscape')->andReturnSelf();
        $pdf->shouldReceive('stream')->once()->with('pagamentos.pdf')
            ->andReturn(new Response('%PDF-teste', 200, ['Content-Type' => 'application/pdf']));
        Pdf::shouldReceive('loadView')
            ->once()
            ->with('pdf.table', Mockery::on(fn (array $data): bool => count($data['rows']) === 12
                && $data['filters'] === [
                    'Pagamento' => 'Pagos',
                    'Curso' => 'PDF Informática',
                    'Pesquisa' => 'Exportação',
                ]))
            ->andReturn($pdf);

        $this->actingAs($admin)
            ->get(route('payments.pdf', [
                'course_id' => $course->id,
                'search' => 'Exportação',
            ]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertSee('%PDF-teste');
    }
}
