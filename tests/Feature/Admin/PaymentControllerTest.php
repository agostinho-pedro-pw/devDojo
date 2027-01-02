<?php

namespace Tests\Feature\Admin;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Mockery;
use Tests\TestCase;

class PaymentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_inscription_payment_approves_candidate_without_creating_a_second_payment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Course::factory()->create();
        AcademicYear::create(['designation' => '2026/2027']);
        $enrollment = Enrollment::factory()->create();
        $paymentId = $enrollment->payment()->value('id');
        $paymentData = [
            'type' => Payment::TYPE_INSCRIPTION,
            'target_id' => $enrollment->id,
            'amount' => '50000',
            'method' => 'Transferência Bancária',
            'paidAt' => now()->toDateString(),
        ];

        $response = $this->actingAs($admin)->post(route('payments.store'), $paymentData);

        $response->assertRedirect(route('payments.show', $paymentId));
        $this->assertDatabaseHas('payments', [
            'id' => $paymentId,
            'type' => Payment::TYPE_INSCRIPTION,
            'amount' => '50000.00',
            'method' => 'Transferência Bancária',
            'status' => 'pago',
        ]);
        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'status' => Enrollment::APPROVED_STATUS,
        ]);

        $this->post(route('payments.store'), $paymentData)
            ->assertSessionHasErrors('target_id');

        $this->assertDatabaseCount('payments', 1);
    }

    public function test_propina_cannot_be_registered_twice_for_the_same_month_and_academic_year(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $academicYear = AcademicYear::create(['designation' => '2026/2027']);
        $registration = Registration::create([
            'fullName' => 'Aluno Matriculado',
            'studentId' => 'AL-00126',
            'idCard' => 'BI-00126',
            'gender' => 'Masculino',
            'academic_year_id' => $academicYear->id,
        ]);
        $paymentData = [
            'type' => Payment::TYPE_TUITION,
            'target_id' => $registration->id,
            'amount' => '15000',
            'method' => 'Multicaixa Express',
            'paidAt' => now()->toDateString(),
            'month' => 1,
        ];

        $this->actingAs($admin)
            ->post(route('payments.store'), $paymentData)
            ->assertRedirect();

        $this->post(route('payments.store'), $paymentData)
            ->assertSessionHasErrors('month');

        $this->assertDatabaseCount('payments', 1);
        $this->assertDatabaseHas('payments', [
            'registration_id' => $registration->id,
            'academic_year_id' => $academicYear->id,
            'payment_month' => 1,
            'type' => Payment::TYPE_TUITION,
            'status' => 'pago',
        ]);
    }

    public function test_payment_search_only_returns_unpaid_candidates_or_registered_students(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $academicYear = AcademicYear::create(['designation' => '2026/2027']);
        $paidEnrollment = Enrollment::create([
            'fullName' => 'Candidato já pago',
            'gender' => 'Masculino',
            'academic_year_id' => $academicYear->id,
        ]);
        $unpaidEnrollment = Enrollment::create([
            'fullName' => 'Candidato por pagar',
            'gender' => 'Feminino',
            'academic_year_id' => $academicYear->id,
        ]);
        $paidEnrollment->payment()->update(['status' => 'pago']);
        $registration = Registration::create([
            'fullName' => 'Aluno matriculado',
            'studentId' => 'AL-00426',
            'gender' => 'Feminino',
            'academic_year_id' => $academicYear->id,
        ]);

        $this->actingAs($admin)
            ->get(route('payments.create', [
                'type' => Payment::TYPE_INSCRIPTION,
                'search' => 'CAND-',
            ]))
            ->assertOk()
            ->assertViewHas('targets', fn ($targets): bool => $targets->modelKeys() === [$unpaidEnrollment->id]);

        $this->get(route('payments.create', [
            'type' => Payment::TYPE_TUITION,
            'search' => 'AL-00426',
        ]))
            ->assertOk()
            ->assertViewHas('targets', fn ($targets): bool => $targets->modelKeys() === [$registration->id]);
    }

    public function test_history_shows_paid_legacy_inscriptions_and_hides_unpaid_payments(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Course::factory()->create();
        AcademicYear::create(['designation' => '2026/2027']);
        $paidEnrollment = Enrollment::factory()->create(['fullName' => 'Candidata paga']);
        $unpaidEnrollment = Enrollment::factory()->create(['fullName' => 'Candidato por pagar']);
        $paidEnrollment->payment()->update([
            'status' => 'pago',
            'paidAt' => now(),
        ]);
        $paidEnrollment->delete();

        $response = $this->actingAs($admin)->get(route('payments.index'));

        $response->assertOk()
            ->assertSee('Candidata paga')
            ->assertSee(Payment::TYPE_INSCRIPTION)
            ->assertSee('—')
            ->assertDontSee('Candidato por pagar');
        $this->assertSame('naoPago', $unpaidEnrollment->payment()->value('status'));
    }

    public function test_paid_payment_receipt_download_uses_its_stable_receipt_number(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $academicYear = AcademicYear::create(['designation' => '2026/2027']);
        $registration = Registration::create([
            'fullName' => 'Aluno com recibo',
            'studentId' => 'AL-00226',
            'gender' => 'Feminino',
            'academic_year_id' => $academicYear->id,
        ]);
        $payment = $registration->payments()->create([
            'academic_year_id' => $academicYear->id,
            'type' => 'Emolumentos',
            'amount' => '5000.00',
            'method' => 'TPA/Cartão',
            'status' => 'pago',
            'paidAt' => now(),
        ]);
        $receiptNumber = $payment->receiptNumber();
        $pdf = Mockery::mock(\Barryvdh\DomPDF\PDF::class);
        $pdf->shouldReceive('setPaper')->once()->with('A4', 'portrait')->andReturnSelf();
        $pdf->shouldReceive('download')->once()->with($receiptNumber.'.pdf')
            ->andReturn(new Response('%PDF-teste', 200, ['Content-Type' => 'application/pdf']));
        Pdf::shouldReceive('loadView')
            ->once()
            ->with('admin.payments.receipt', Mockery::on(
                fn (array $data): bool => $data['payment']->is($payment)
                    && $data['receiptNumber'] === $receiptNumber
            ))
            ->andReturn($pdf);

        $this->actingAs($admin)
            ->get(route('payments.receipt', $payment))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertSee('%PDF-teste');
    }

    public function test_migration_rollback_refuses_to_drop_new_payment_records(): void
    {
        $academicYear = AcademicYear::create(['designation' => '2026/2027']);
        $registration = Registration::create([
            'fullName' => 'Aluno com propina',
            'studentId' => 'AL-00326',
            'gender' => 'Masculino',
            'academic_year_id' => $academicYear->id,
        ]);
        $payment = $registration->payments()->create([
            'academic_year_id' => $academicYear->id,
            'type' => Payment::TYPE_TUITION,
            'amount' => '15000.00',
            'method' => 'Multicaixa Express',
            'payment_month' => 1,
            'status' => 'pago',
            'paidAt' => now(),
        ]);
        $migration = require database_path(
            'migrations/2027_01_02_175217_expand_payments_for_candidate_and_student_fees.php'
        );

        try {
            $migration->down();
            $this->fail('O rollback devia recusar pagamentos que não cabem no esquema anterior.');
        } catch (\RuntimeException $exception) {
            $this->assertSame(
                'Não é possível reverter: existem pagamentos que não cabem no esquema anterior.',
                $exception->getMessage()
            );
        }

        $this->assertModelExists($payment);
    }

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
            ->assertViewHas('payments', fn ($payments): bool => $payments->currentPage() === 2
                && $payments->total() === 11
                && str_contains($payments->previousPageUrl(), 'course_id='.$course->id)
                && str_contains($payments->previousPageUrl(), 'search=Candidatura'));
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
