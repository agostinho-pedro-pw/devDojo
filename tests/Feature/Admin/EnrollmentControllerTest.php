<?php

namespace Tests\Feature\Admin;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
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

    public function test_enrollment_details_render_real_data_and_available_documents(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $academicYear = AcademicYear::create(['designation' => '2026/2027']);
        $firstCourse = Course::factory()->create(['courseName' => 'Informática']);
        $thirdCourse = Course::factory()->create(['courseName' => 'Contabilidade']);

        Storage::fake('local');
        Storage::disk('local')->put('enrollments/bi/identity.pdf', '%PDF-identity');

        $enrollment = Enrollment::factory()->create([
            'fullName' => 'Maria da Silva',
            'course_id' => $firstCourse->id,
            'courseId2' => null,
            'courseId3' => $thirdCourse->id,
            'academic_year_id' => $academicYear->id,
            'idPath' => 'enrollments/bi/identity.pdf',
            'certificatePath' => null,
        ]);

        $response = $this->actingAs($admin)
            ->get(route('enrollments.show', $enrollment));

        $response->assertOk()
            ->assertSee('Maria da Silva')
            ->assertSee('MS')
            ->assertSee('Informática')
            ->assertSee('1.ª opção')
            ->assertSee('3.ª opção')
            ->assertDontSee('2.ª opção')
            ->assertSee('Documento não enviado')
            ->assertSee('13 B')
            ->assertSee(route('enrollments.documents.show', [$enrollment, 'identity']), false)
            ->assertSee('target="_blank"', false);

        $response->assertSeeInOrder([
            route('enrollments.report', $enrollment),
            'target="_blank"',
            'rel="noopener"',
            'Descarregar PDF',
        ], false);

        $this->get(route('enrollments.documents.show', [$enrollment, 'identity']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_enrollment_report_streams_inline_pdf_and_formats_print_view(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $academicYear = AcademicYear::create(['designation' => '2026/2027']);
        $firstCourse = Course::factory()->create(['courseName' => 'Informática']);
        $thirdCourse = Course::factory()->create(['courseName' => 'Contabilidade']);
        $enrollment = Enrollment::factory()->create([
            'enrollmentCode' => 'CAND-123',
            'status' => 'pendente',
            'course_id' => $firstCourse->id,
            'courseId2' => null,
            'courseId3' => $thirdCourse->id,
            'academic_year_id' => $academicYear->id,
        ]);

        $response = $this->actingAs($admin)
            ->get(route('enrollments.report', $enrollment));

        $response->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'inline; filename=ficha-candidatura-CAND-123.pdf');

        $issuedAt = now();
        $html = view('admin.enrollments.report.index', [
            'enrollment' => $enrollment->load(['course', 'course2', 'course3', 'academicYear']),
            'issuedAt' => $issuedAt,
        ])->render();

        $this->assertStringContainsString('<h1>Ficha da Candidatura</h1>', $html);
        $this->assertStringNotContainsString('<div class="marca">sgSchool</div>', $html);
        $this->assertStringContainsString('<td>Pendente</td>', $html);
        $this->assertStringContainsString('1.ª opção', $html);
        $this->assertStringContainsString('3.ª opção', $html);
        $this->assertStringNotContainsString('2.ª opção', $html);
        $this->assertStringContainsString('Documento emitido em '.$issuedAt->format('d/m/Y').' às '.$issuedAt->format('H:i'), $html);
        $this->assertStringContainsString('size: A4;', $html);
        $this->assertStringContainsString('border-bottom: 1px solid #183b66;', $html);
        $this->assertStringNotContainsString('background: #183b66;', $html);
    }

    public function test_only_approved_paid_enrollments_can_open_prefilled_registration(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $academicYear = AcademicYear::create(['designation' => '2026/2027']);
        $course = Course::factory()->create(['courseName' => 'Informática']);
        $eligibleEnrollment = Enrollment::factory()->create([
            'fullName' => 'Candidato Elegível',
            'course_id' => $course->id,
            'academic_year_id' => $academicYear->id,
            'status' => Enrollment::APPROVED_STATUS,
        ]);
        $eligibleEnrollment->payment()->update(['status' => 'pago']);

        $this->actingAs($admin)
            ->get(route('enrollments.show', $eligibleEnrollment))
            ->assertOk()
            ->assertSee('Matricular')
            ->assertSee(route('enrollments.accept', $eligibleEnrollment), false)
            ->assertDontSee('A matrícula requer candidatura aprovada e pagamento confirmado.');

        $this->post(route('enrollments.accept', $eligibleEnrollment))
            ->assertRedirect(route('registrations.create', [
                'enrollmentCode' => $eligibleEnrollment->enrollmentCode,
            ]));

        $this->get(route('registrations.create', [
            'enrollmentCode' => $eligibleEnrollment->enrollmentCode,
        ]))
            ->assertOk()
            ->assertSee('Candidato Elegível')
            ->assertSee('Dados do aluno');

        $pendingEnrollment = Enrollment::factory()->create([
            'academic_year_id' => $academicYear->id,
            'status' => Enrollment::PENDING_STATUS,
        ]);
        $approvedUnpaidEnrollment = Enrollment::factory()->create([
            'academic_year_id' => $academicYear->id,
            'status' => Enrollment::APPROVED_STATUS,
        ]);

        foreach ([$pendingEnrollment, $approvedUnpaidEnrollment] as $enrollment) {
            $this->get(route('enrollments.show', $enrollment))
                ->assertOk()
                ->assertSee('A matrícula requer candidatura aprovada e pagamento confirmado.')
                ->assertDontSee(route('enrollments.accept', $enrollment), false);
        }
    }

    public function test_enrollment_documents_reject_guests_and_users_without_permission(): void
    {
        $academicYear = AcademicYear::create(['designation' => '2026/2027']);
        $course = Course::factory()->create();

        Storage::fake('local');
        Storage::disk('local')->put('enrollments/bi/identity.pdf', '%PDF-identity');

        $enrollment = Enrollment::factory()->create([
            'course_id' => $course->id,
            'academic_year_id' => $academicYear->id,
            'idPath' => 'enrollments/bi/identity.pdf',
        ]);
        $documentUrl = route('enrollments.documents.show', [$enrollment, 'identity']);

        $this->get($documentUrl)->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create(['role' => 'professor']))
            ->get($documentUrl)
            ->assertForbidden();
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
