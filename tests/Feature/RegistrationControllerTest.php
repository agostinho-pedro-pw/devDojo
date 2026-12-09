<?php

namespace Tests\Feature;

<<<<<<< HEAD
use App\Models\Registration;
=======
use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Registration;
use App\Models\SchoolClass;
>>>>>>> 5cdc36a (Agent host session 147126e1-d90a-430b-986f-5da98dcceffe - baseline checkpoint)
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationControllerTest extends TestCase
{
    use RefreshDatabase;

<<<<<<< HEAD
    public function test_generated_student_id_is_read_only_and_saved_from_server_state(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 6)->setTime(12, 0));

        $formResponse = $this->get(route('add-students'));

        $formResponse->assertOk()
            ->assertSee('name="studentId" class="form-control"', false)
            ->assertSee('readonly', false);

        $studentIdFound = preg_match(
            '/<input id="studentId" name="studentId" class="form-control"\s+value="(AL-\d{3}26)" readonly>/',
            $formResponse->getContent(),
            $studentIdMatch
        );
        $studentIdTokenFound = preg_match(
            '/name="studentIdToken" value="([0-9a-f-]+)"/',
            $formResponse->getContent(),
            $studentIdTokenMatch
        );

        $this->assertSame(1, $studentIdFound);
        $this->assertSame(1, $studentIdTokenFound);

        $this->post(route('registrations.store'), [
            'fullName' => 'Estudante Teste',
            'studentId' => 'AL-99926',
            'studentIdToken' => $studentIdTokenMatch[1],
        ])->assertRedirect(route('all-students'));

        $registration = Registration::firstOrFail();

        $this->assertSame($studentIdMatch[1], $registration->studentId);
        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'studentId' => $studentIdMatch[1],
        ]);
    }

    public function test_generates_another_student_id_when_preview_id_is_already_used(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 6)->setTime(12, 0));

        $formResponse = $this->get(route('add-students'));

        $studentIdFound = preg_match(
            '/<input id="studentId" name="studentId" class="form-control"\s+value="(AL-\d{3}26)" readonly>/',
            $formResponse->getContent(),
            $studentIdMatch
        );
        $studentIdTokenFound = preg_match(
            '/name="studentIdToken" value="([0-9a-f-]+)"/',
            $formResponse->getContent(),
            $studentIdTokenMatch
        );

        $this->assertSame(1, $studentIdFound);
        $this->assertSame(1, $studentIdTokenFound);

        Registration::create(['studentId' => $studentIdMatch[1]]);

        $this->post(route('registrations.store'), [
            'fullName' => 'Estudante Teste',
            'studentId' => $studentIdMatch[1],
            'studentIdToken' => $studentIdTokenMatch[1],
        ])->assertRedirect(route('all-students'));

        $registrations = Registration::orderBy('id')->get();

        $this->assertSame(2, $registrations->count());
        $this->assertNotSame($registrations[0]->studentId, $registrations[1]->studentId);
        $this->assertMatchesRegularExpression('/\AAL-\d{3}26\z/', $registrations[1]->studentId);
=======
    public function test_registration_form_returns_404_for_pending_enrollment(): void
    {
        $enrollment = Enrollment::create([
            'fullName' => 'Estudante Candidato',
            'gender' => 'Masculino',
        ]);

        $this->get(route('registrations.create', [
            'enrollment' => $enrollment->id,
        ]))->assertNotFound();
    }

    public function test_store_creates_registration_and_marks_enrollment_as_registered(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 6)->setTime(12, 0));

        $course = Course::create([
            'courseCode' => 'INF',
            'courseName' => 'Informática',
        ]);
        $schoolClass = SchoolClass::create([
            'className' => '10A',
            'course_id' => $course->id,
            'period' => 'manha',
        ]);
        $academicYear = new AcademicYear;
        $academicYear->designation = '2026/2027';
        $academicYear->start_date = '2026-09-01';
        $academicYear->end_date = '2027-07-31';
        $academicYear->save();
        $enrollment = Enrollment::create([
            'fullName' => 'Estudante Candidato',
            'dateOfBirth' => '2010-04-15',
            'phone' => '923000111',
            'email' => 'candidato@example.test',
            'gender' => 'Masculino',
            'course_id' => $course->id,
            'status' => 'aceite',
        ]);

        $this->post(route('registrations.store'), [
            'enrollment' => $enrollment->id,
            'schoolClassId' => $schoolClass->id,
            'academicYearId' => $academicYear->id,
            'period' => 'tarde',
        ])
            ->assertRedirect(route('registrations.index'))
            ->assertSessionHas('success', 'Matrícula criada com sucesso.');

        $registration = Registration::firstOrFail();

        $this->assertSame('Estudante Candidato', $registration->fullName);
        $this->assertSame($course->id, $registration->courseId);
        $this->assertSame($schoolClass->id, $registration->schoolClassId);
        $this->assertSame($academicYear->id, $registration->academicYearId);
        $this->assertSame('tarde', $registration->period);
        $this->assertMatchesRegularExpression('/\A\d{3}26\z/', $registration->studentId);
        $this->assertSame('matriculado', $enrollment->fresh()->status);
    }

    public function test_store_rejects_enrollments_that_are_not_accepted(): void
    {
        $course = Course::create([
            'courseCode' => 'INF',
            'courseName' => 'Informática',
        ]);
        $schoolClass = SchoolClass::create([
            'className' => '10A',
            'course_id' => $course->id,
            'period' => 'manha',
        ]);
        $academicYear = new AcademicYear;
        $academicYear->designation = '2026/2027';
        $academicYear->start_date = '2026-09-01';
        $academicYear->end_date = '2027-07-31';
        $academicYear->save();
        $enrollment = Enrollment::create([
            'fullName' => 'Estudante Candidato',
            'gender' => 'Masculino',
        ]);

        $this->from(route('registrations.create', [
            'enrollment' => $enrollment->id,
        ]))
            ->post(route('registrations.store'), [
                'enrollment' => $enrollment->id,
                'schoolClassId' => $schoolClass->id,
                'academicYearId' => $academicYear->id,
                'period' => 'manha',
            ])
            ->assertSessionHasErrors('enrollment');

        $this->assertSame(0, Registration::count());
        $this->assertSame('pedente', $enrollment->fresh()->status);
>>>>>>> 5cdc36a (Agent host session 147126e1-d90a-430b-986f-5da98dcceffe - baseline checkpoint)
    }
}
