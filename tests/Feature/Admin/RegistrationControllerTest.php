<?php

namespace Tests\Feature\Admin;

use App\Models\AcademicYear;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\Room;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_is_assigned_to_an_available_matching_class(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->createAcademicData(2);

        $response = $this->post(route('registrations.store'), [
            'fullName' => 'Aluno Novo',
            'email' => 'aluno.novo@sgschool.com',
            'courseId' => $data['course']->id,
            'class_level_id' => $data['classLevel']->classLevelId,
            'period' => 'manha',
            'studentIdToken' => 'teste',
        ]);

        $response->assertRedirect(route('registrations.index'));
        $this->assertDatabaseHas('registrations', [
            'email' => 'aluno.novo@sgschool.com',
            'studentId' => 'AL-001'.now()->format('y'),
            'courseId' => $data['course']->id,
            'schoolClassId' => $data['schoolClass']->id,
            'academic_year_id' => $data['academicYear']->id,
        ]);
    }

    public function test_registration_number_is_sequential_and_includes_soft_deleted_numbers(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->createAcademicData(3);
        Registration::create([
            'fullName' => 'Aluno existente',
            'studentId' => 'AL-001'.now()->format('y'),
            'courseId' => $data['course']->id,
            'schoolClassId' => $data['schoolClass']->id,
            'academic_year_id' => $data['academicYear']->id,
            'period' => 'manha',
        ]);
        $deletedRegistration = Registration::create([
            'fullName' => 'Aluno removido',
            'studentId' => 'AL-002'.now()->format('y'),
            'courseId' => $data['course']->id,
            'schoolClassId' => $data['schoolClass']->id,
            'academic_year_id' => $data['academicYear']->id,
            'period' => 'manha',
        ]);
        $deletedRegistration->delete();

        $this->post(route('registrations.store'), [
            'fullName' => 'Aluno seguinte',
            'email' => 'aluno.seguinte@sgschool.com',
            'courseId' => $data['course']->id,
            'class_level_id' => $data['classLevel']->classLevelId,
            'period' => 'manha',
            'studentIdToken' => 'teste',
        ])->assertRedirect(route('registrations.index'));

        $this->assertDatabaseHas('registrations', [
            'email' => 'aluno.seguinte@sgschool.com',
            'studentId' => 'AL-003'.now()->format('y'),
        ]);
    }

    public function test_registration_warns_when_no_matching_class_has_capacity(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->createAcademicData(1);
        Registration::create([
            'fullName' => 'Aluno Ocupado',
            'studentId' => 'AL-001',
            'courseId' => $data['course']->id,
            'schoolClassId' => $data['schoolClass']->id,
            'academic_year_id' => $data['academicYear']->id,
            'period' => 'manha',
        ]);

        $response = $this->from(route('registrations.create'))->post(route('registrations.store'), [
            'fullName' => 'Aluno Sem Vaga',
            'email' => 'semvaga@sgschool.com',
            'courseId' => $data['course']->id,
            'class_level_id' => $data['classLevel']->classLevelId,
            'period' => 'manha',
            'studentIdToken' => 'teste',
        ]);

        $response->assertRedirect(route('registrations.create'))
            ->assertSessionHasErrors('schoolClassId');
    }

    public function test_registration_search_only_lists_approved_paid_unregistered_enrollments(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->createAcademicData(4);
        $eligibleEnrollment = $this->createEnrollment(
            $data['course'],
            $data['academicYear'],
            Enrollment::APPROVED_STATUS,
            'pago'
        );
        $this->createEnrollment(
            $data['course'],
            $data['academicYear'],
            Enrollment::PENDING_STATUS,
            'pago'
        );
        $this->createEnrollment(
            $data['course'],
            $data['academicYear'],
            Enrollment::APPROVED_STATUS,
            'naoPago'
        );
        $registeredEnrollment = $this->createEnrollment(
            $data['course'],
            $data['academicYear'],
            Enrollment::APPROVED_STATUS,
            'pago'
        );
        $registration = Registration::create([
            'fullName' => $registeredEnrollment->fullName,
            'studentId' => 'AL-001',
            'idCard' => $registeredEnrollment->idCard,
            'enrollment_id' => $registeredEnrollment->id,
        ]);
        $registration->delete();

        $this->get(route('registrations.create'))
            ->assertOk()
            ->assertViewHas('eligibleEnrollments', fn (Collection $enrollments): bool => $enrollments
                ->modelKeys() === [$eligibleEnrollment->id]);
    }

    public function test_non_inscription_payment_does_not_make_candidate_eligible_for_registration(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->createAcademicData(4);
        $enrollment = $this->createEnrollment(
            $data['course'],
            $data['academicYear'],
            Enrollment::APPROVED_STATUS,
            'pago'
        );
        $enrollment->payment()->update(['type' => Payment::TYPE_TUITION]);

        $this->get(route('registrations.create'))
            ->assertOk()
            ->assertViewHas('eligibleEnrollments', fn (Collection $enrollments): bool => $enrollments->isEmpty());
    }

    public function test_pending_enrollment_cannot_be_registered_from_direct_request(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->createAcademicData(2);
        $enrollment = $this->createEnrollment(
            $data['course'],
            $data['academicYear'],
            Enrollment::PENDING_STATUS,
            'pago'
        );

        $this->from(route('registrations.create'))
            ->post(route('registrations.store'), [
                'enrollment' => $enrollment->id,
                'courseId' => $data['course']->id,
                'schoolClassId' => $data['schoolClass']->id,
            ])
            ->assertRedirect(route('registrations.create'))
            ->assertSessionHasErrors('enrollment');

        $this->assertDatabaseMissing('registrations', ['enrollment_id' => $enrollment->id]);
    }

    public function test_unpaid_enrollment_cannot_be_registered_from_direct_request(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->createAcademicData(2);
        $enrollment = $this->createEnrollment(
            $data['course'],
            $data['academicYear'],
            Enrollment::APPROVED_STATUS,
            'naoPago'
        );

        $this->from(route('registrations.create'))
            ->post(route('registrations.store'), [
                'enrollment' => $enrollment->id,
                'courseId' => $data['course']->id,
                'schoolClassId' => $data['schoolClass']->id,
            ])
            ->assertRedirect(route('registrations.create'))
            ->assertSessionHasErrors('enrollment');

        $this->assertDatabaseMissing('registrations', ['enrollment_id' => $enrollment->id]);
    }

    public function test_enrollment_cannot_be_registered_twice(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->createAcademicData(3);
        $enrollment = $this->createEnrollment(
            $data['course'],
            $data['academicYear'],
            Enrollment::APPROVED_STATUS,
            'pago'
        );
        $payload = [
            'enrollment' => $enrollment->id,
            'courseId' => $data['course']->id,
            'schoolClassId' => $data['schoolClass']->id,
        ];

        $this->post(route('registrations.store'), $payload)
            ->assertRedirect(route('registrations.index'));
        $this->from(route('registrations.create'))
            ->post(route('registrations.store'), $payload)
            ->assertRedirect(route('registrations.create'))
            ->assertSessionHasErrors('enrollment');

        $this->assertSame(
            1,
            Registration::withTrashed()->where('enrollment_id', $enrollment->id)->count()
        );
        $this->assertSame(Enrollment::APPROVED_STATUS, $enrollment->fresh()->status);
    }

    public function test_registration_edit_cannot_move_student_into_a_full_class(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->createAcademicData(1);
        $sourceRoom = Room::create(['designation' => 'Sala Origem', 'capacity' => 5]);
        $sourceClass = SchoolClass::create([
            'className' => '10.ª B',
            'course_id' => $data['course']->id,
            'class_level_id' => $data['classLevel']->classLevelId,
            'room_id' => $sourceRoom->room_id,
            'period' => 'manha',
            'academic_year_id' => $data['academicYear']->id,
        ]);
        Registration::create([
            'fullName' => 'Aluno da turma cheia',
            'studentId' => 'AL-001',
            'courseId' => $data['course']->id,
            'schoolClassId' => $data['schoolClass']->id,
            'academic_year_id' => $data['academicYear']->id,
            'period' => 'manha',
        ]);
        $registrationToMove = Registration::create([
            'fullName' => 'Aluno a transferir',
            'studentId' => 'AL-002',
            'courseId' => $data['course']->id,
            'schoolClassId' => $sourceClass->id,
            'academic_year_id' => $data['academicYear']->id,
            'period' => 'manha',
        ]);

        $this->from(route('registrations.edit', $registrationToMove))
            ->put(route('registrations.update', $registrationToMove), [
                'gender' => 'Masculino',
                'period' => 'manha',
                'courseId' => $data['course']->id,
                'schoolClassId' => $data['schoolClass']->id,
            ])
            ->assertRedirect(route('registrations.edit', $registrationToMove))
            ->assertSessionHasErrors('schoolClassId');

        $this->assertSame($sourceClass->id, $registrationToMove->fresh()->schoolClassId);
        $this->assertSame(1, $data['schoolClass']->registrations()->count());
    }

    /**
     * @return array{academicYear: AcademicYear, course: Course, classLevel: ClassLevel, schoolClass: SchoolClass}
     */
    private function createAcademicData(int $capacity): array
    {
        $academicYear = AcademicYear::query()->firstOrCreate(['designation' => '2026/2027']);
        $course = Course::create(['courseCode' => 'INF', 'courseName' => 'Informática']);
        $classLevel = ClassLevel::create(['classLevelName' => '10.ª Classe']);
        $room = Room::create([
            'designation' => 'Sala Teste',
            'capacity' => $capacity,
        ]);
        $schoolClass = SchoolClass::create([
            'className' => '10.ª A',
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'room_id' => $room->room_id,
            'period' => 'manha',
            'academic_year_id' => $academicYear->id,
        ]);

        return compact('academicYear', 'course', 'classLevel', 'schoolClass');
    }

    private function createEnrollment(
        Course $course,
        AcademicYear $academicYear,
        string $status,
        string $paymentStatus
    ): Enrollment {
        $enrollment = Enrollment::factory()->create([
            'course_id' => $course->id,
            'academic_year_id' => $academicYear->id,
            'status' => $status,
        ]);
        $enrollment->payment()->update(['status' => $paymentStatus]);

        return $enrollment;
    }
}
