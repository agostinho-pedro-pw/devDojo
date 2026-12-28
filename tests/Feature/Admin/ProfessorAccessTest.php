<?php

namespace Tests\Feature\Admin;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Curriculum;
use App\Models\Professor;
use App\Models\Registration;
use App\Models\SchoolClass;
use App\Models\Score;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use Database\Seeders\ProfessorUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfessorAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_professor_seeder_links_the_requested_account_to_an_assigned_professor(): void
    {
        $course = Course::create(['courseCode' => 'INF', 'courseName' => 'Informática']);
        $classLevel = ClassLevel::create(['classLevelName' => '10.ª Classe']);
        $academicYear = AcademicYear::query()->firstOrCreate(['designation' => '2026/2027']);
        $schoolClass = SchoolClass::create([
            'className' => '10.ª A',
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'period' => 'manhã',
            'academic_year_id' => $academicYear->id,
        ]);
        $subject = Subject::create(['name' => 'Matemática', 'code' => 'MAT']);
        $professor = Professor::create([
            'subject_id' => $subject->id,
            'fullName' => 'Professor de Matemática',
            'idCard' => 'PROF-1',
        ]);
        TeachingAssignment::create([
            'professor_id' => $professor->id,
            'subject_id' => $subject->id,
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $academicYear->id,
        ]);

        $this->seed(ProfessorUserSeeder::class);

        $user = User::where('username', 'professor@sgschool.com')->firstOrFail();

        $this->assertSame('professor', $user->role);
        $this->assertTrue(Hash::check('Professor@2026', $user->password));
        $this->assertSame($professor->id, $user->professor->id);
        $this->assertTrue(
            TeachingAssignment::where('professor_id', $user->professor->id)->exists()
        );
    }

    public function test_professor_sees_only_own_class_roster_and_cannot_change_class_id(): void
    {
        $data = $this->createProfessorData();

        $this->actingAs($data['user'])
            ->get(route('studentsByClass.index', [
                'academic_year_id' => $data['academicYear']->id,
                'school_class_id' => $data['schoolClass']->id,
            ]))
            ->assertOk()
            ->assertSee('Turma do Professor')
            ->assertSee('Aluno da Turma')
            ->assertDontSee('Turma de Outro Professor')
            ->assertDontSee('Aluno de Outra Turma')
            ->assertDontSee('923000001')
            ->assertDontSee('Boletim')
            ->assertDontSee('Detalhes');

        $this->get(route('studentsByClass.index', [
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $data['otherClass']->id,
        ]))->assertForbidden();
    }

    public function test_professor_lists_only_own_assignments_and_cannot_change_assignment_id(): void
    {
        $data = $this->createProfessorData();

        $this->actingAs($data['user'])
            ->get(route('scores.index', [
                'teaching_assignment_id' => $data['assignment']->id,
                'trimester' => 1,
            ]))
            ->assertOk()
            ->assertSee('Aluno da Turma')
            ->assertDontSee('Professor de Outra Turma')
            ->assertDontSee('Aluno de Outra Turma');

        $this->get(route('scores.index', [
            'teaching_assignment_id' => $data['otherAssignment']->id,
            'trimester' => 1,
        ]))->assertForbidden();

        $this->get(route('attendances.index', [
            'teaching_assignment_id' => $data['assignment']->id,
            'date' => '2026-10-01',
        ]))
            ->assertOk()
            ->assertSee('Aluno da Turma')
            ->assertDontSee('Professor de Outra Turma')
            ->assertDontSee('Aluno de Outra Turma');

        $this->get(route('attendances.index', [
            'teaching_assignment_id' => $data['otherAssignment']->id,
            'date' => '2026-10-01',
        ]))->assertForbidden();
    }

    public function test_professor_can_launch_scores_and_attendance_only_for_own_assignments(): void
    {
        $data = $this->createProfessorData();
        $newRegistration = Registration::create([
            'fullName' => 'Novo Aluno',
            'studentId' => 'AL-103',
            'courseId' => $data['course']->id,
            'schoolClassId' => $data['schoolClass']->id,
        ]);

        $this->actingAs($data['user'])
            ->post(route('scores.store'), [
                'registration_id' => $newRegistration->id,
                'teaching_assignment_id' => $data['assignment']->id,
                'trimester' => 1,
                'p1' => 14,
                'p2' => 12,
                'mac' => 14,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('scores', [
            'registration_id' => $newRegistration->id,
            'teaching_assignment_id' => $data['assignment']->id,
        ]);

        $this->post(route('scores.store'), [
            'registration_id' => $data['otherRegistration']->id,
            'teaching_assignment_id' => $data['otherAssignment']->id,
            'trimester' => 1,
            'p1' => 14,
            'p2' => 12,
            'mac' => 14,
        ])->assertForbidden();

        $this->post(route('attendances.store'), [
            'teaching_assignment_id' => $data['assignment']->id,
            'date' => '2026-10-01',
            'absent_registration_ids' => [$newRegistration->id],
        ])->assertRedirect();

        $this->assertDatabaseHas('attendances', [
            'registration_id' => $newRegistration->id,
            'teaching_assignment_id' => $data['assignment']->id,
        ]);

        $this->post(route('attendances.store'), [
            'teaching_assignment_id' => $data['otherAssignment']->id,
            'date' => '2026-10-01',
            'absent_registration_ids' => [$data['otherRegistration']->id],
        ])->assertForbidden();
    }

    public function test_professor_cannot_update_or_delete_another_teachers_score(): void
    {
        $data = $this->createProfessorData();
        $otherScore = Score::create([
            'registration_id' => $data['otherRegistration']->id,
            'teaching_assignment_id' => $data['otherAssignment']->id,
            'trimester' => 1,
            'p1' => 10,
            'p2' => 10,
            'mac' => 10,
        ]);

        $this->actingAs($data['user'])
            ->patch(route('scores.update', $otherScore), [
                'p1' => 16,
                'p2' => 17,
                'mac' => 16,
            ])
            ->assertForbidden();

        $this->delete(route('scores.destroy', $otherScore))->assertForbidden();

        $this->assertDatabaseHas('scores', [
            'id' => $otherScore->id,
            'p1' => 10,
            'p2' => 10,
            'mac' => 10,
        ]);
    }

    public function test_professor_can_consult_only_grade_sheets_for_own_classes(): void
    {
        $data = $this->createProfessorData();

        $this->actingAs($data['user'])
            ->get(route('gradeSheet.index', [
                'academic_year_id' => $data['academicYear']->id,
                'school_class_id' => $data['schoolClass']->id,
                'period' => 1,
            ]))
            ->assertOk()
            ->assertSee('Aluno da Turma')
            ->assertDontSee('Aluno de Outra Turma')
            ->assertSee('Área do Professor')
            ->assertDontSee('Utilizadores');

        $this->get(route('gradeSheet.index', [
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $data['otherClass']->id,
            'period' => 1,
        ]))->assertForbidden();

        $this->get(route('gradeSheet.pdf', [
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $data['otherClass']->id,
            'period' => 1,
        ]))->assertForbidden();
    }

    public function test_professor_portal_shows_only_own_assignments_students_scores_and_attendance(): void
    {
        $data = $this->createProfessorData();
        $registration = Registration::query()
            ->where('schoolClassId', $data['schoolClass']->id)
            ->firstOrFail();
        Score::create([
            'registration_id' => $registration->id,
            'teaching_assignment_id' => $data['assignment']->id,
            'trimester' => 1,
            'p1' => 17,
            'p2' => 18,
            'mac' => 17.5,
        ]);
        Score::create([
            'registration_id' => $data['otherRegistration']->id,
            'teaching_assignment_id' => $data['otherAssignment']->id,
            'trimester' => 1,
            'p1' => 4,
            'p2' => 5,
            'mac' => 4.5,
        ]);
        Attendance::create([
            'registration_id' => $registration->id,
            'teaching_assignment_id' => $data['assignment']->id,
            'date' => '2026-10-03',
            'justified' => false,
        ]);
        Attendance::create([
            'registration_id' => $data['otherRegistration']->id,
            'teaching_assignment_id' => $data['otherAssignment']->id,
            'date' => '2026-10-04',
            'justified' => false,
        ]);

        $this->actingAs($data['user'])
            ->get(route('professor.portal.classes'))
            ->assertOk()
            ->assertSee('Turma do Professor')
            ->assertSee('Aluno da Turma')
            ->assertDontSee('Aluno de Outra Turma')
            ->assertDontSee('Turma de Outro Professor');

        $this->get(route('professor.portal.scores', [
            'teaching_assignment_id' => $data['assignment']->id,
            'trimester' => 1,
        ]))
            ->assertOk()
            ->assertSee('Aluno da Turma')
            ->assertSee('17,50')
            ->assertDontSee('Aluno de Outra Turma')
            ->assertDontSee('4,50');

        $this->get(route('professor.portal.attendance', [
            'teaching_assignment_id' => $data['assignment']->id,
            'date' => '2026-10-03',
        ]))
            ->assertOk()
            ->assertSee('Aluno da Turma')
            ->assertSee('03/10/2026')
            ->assertDontSee('Aluno de Outra Turma')
            ->assertDontSee('04/10/2026');

        $this->get(route('professor.portal.index'))
            ->assertRedirectToRoute('professor.portal.profile');

        $this->get(route('student.portal.index'))->assertForbidden();
        $this->get(route('dashboard'))->assertForbidden();
    }

    /**
     * @return array{
     *     user: User,
     *     course: Course,
     *     academicYear: AcademicYear,
     *     schoolClass: SchoolClass,
     *     otherClass: SchoolClass,
     *     assignment: TeachingAssignment,
     *     otherAssignment: TeachingAssignment,
     *     otherRegistration: Registration
     * }
     */
    private function createProfessorData(): array
    {
        $user = User::factory()->create([
            'username' => 'professor@sgschool.com',
            'role' => 'professor',
        ]);
        $course = Course::create(['courseCode' => 'INF', 'courseName' => 'Informática']);
        $classLevel = ClassLevel::create(['classLevelName' => '10.ª Classe']);
        $academicYear = AcademicYear::query()->firstOrCreate(['designation' => '2026/2027']);
        $ownSubject = Subject::create(['name' => 'Matemática', 'code' => 'MAT']);
        $otherSubject = Subject::create(['name' => 'Português', 'code' => 'POR']);
        $professor = Professor::create([
            'subject_id' => $ownSubject->id,
            'user_id' => $user->id,
            'fullName' => 'Professor da Turma',
            'idCard' => 'PROF-1',
        ]);
        $otherProfessor = Professor::create([
            'subject_id' => $otherSubject->id,
            'fullName' => 'Professor de Outra Turma',
            'idCard' => 'PROF-2',
        ]);
        $schoolClass = SchoolClass::create([
            'className' => 'Turma do Professor',
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'period' => 'manhã',
            'academic_year_id' => $academicYear->id,
        ]);
        $otherClass = SchoolClass::create([
            'className' => 'Turma de Outro Professor',
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'period' => 'tarde',
            'academic_year_id' => $academicYear->id,
        ]);
        $assignment = TeachingAssignment::create([
            'professor_id' => $professor->id,
            'subject_id' => $ownSubject->id,
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $academicYear->id,
        ]);
        $otherAssignment = TeachingAssignment::create([
            'professor_id' => $otherProfessor->id,
            'subject_id' => $otherSubject->id,
            'school_class_id' => $otherClass->id,
            'academic_year_id' => $academicYear->id,
        ]);
        Curriculum::create([
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'subject_id' => $ownSubject->id,
        ]);
        Curriculum::create([
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'subject_id' => $otherSubject->id,
        ]);
        Registration::create([
            'fullName' => 'Aluno da Turma',
            'studentId' => 'AL-101',
            'courseId' => $course->id,
            'schoolClassId' => $schoolClass->id,
            'academic_year_id' => $academicYear->id,
            'guardianPhone' => '923000001',
        ]);
        $otherRegistration = Registration::create([
            'fullName' => 'Aluno de Outra Turma',
            'studentId' => 'AL-102',
            'courseId' => $course->id,
            'schoolClassId' => $otherClass->id,
            'academic_year_id' => $academicYear->id,
            'guardianPhone' => '923000002',
        ]);

        return compact(
            'user',
            'course',
            'academicYear',
            'schoolClass',
            'otherClass',
            'assignment',
            'otherAssignment',
            'otherRegistration'
        );
    }
}
