<?php

namespace Tests\Feature\Admin;

use App\Models\AcademicYear;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Registration;
use App\Models\Room;
use App\Models\SchoolClass;
use App\Models\User;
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
}
