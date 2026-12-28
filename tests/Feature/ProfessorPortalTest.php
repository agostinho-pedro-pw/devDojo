<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Professor;
use App\Models\Registration;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfessorPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_professor_profile_page_shows_only_owned_assignments(): void
    {
        $data = $this->createPortalData();

        $this->actingAs($data['professorUser'])
            ->get(route('professor.portal.profile'))
            ->assertOk()
            ->assertSee('Professor do Portal')
            ->assertSee('923100900')
            ->assertSee('N.º de processo')
            ->assertSee('Disciplina do Professor')
            ->assertSee('Turma do Professor')
            ->assertSee(route('professor.portal.classes'), false)
            ->assertSee(route('professor.portal.scores'), false)
            ->assertSee(route('professor.portal.attendance'), false)
            ->assertSee(route('professor.portal.gradeSheet'), false)
            ->assertDontSee('Disciplina Alheia')
            ->assertDontSee('Turma Alheia');
    }

    public function test_professor_class_page_lists_only_students_in_assigned_classes(): void
    {
        $data = $this->createPortalData();

        $this->actingAs($data['professorUser'])
            ->get(route('professor.portal.classes'))
            ->assertOk()
            ->assertSee('Turma do Professor')
            ->assertSee('Aluno do Professor')
            ->assertDontSee('Turma Alheia')
            ->assertDontSee('Aluno Alheio');
    }

    public function test_professor_can_save_scores_and_student_sees_the_average(): void
    {
        $data = $this->createPortalData();

        $this->actingAs($data['professorUser'])
            ->post(route('professor.portal.scores.store', $data['assignment']), [
                'trimester' => 1,
                'scores' => [
                    [
                        'registration_id' => $data['registration']->id,
                        'p1' => 0,
                        'p2' => 10,
                        'mac' => 20,
                    ],
                ],
            ])
            ->assertRedirect(route('professor.portal.scores', [
                'teaching_assignment_id' => $data['assignment']->id,
                'trimester' => 1,
            ]));

        $this->assertDatabaseHas('scores', [
            'registration_id' => $data['registration']->id,
            'teaching_assignment_id' => $data['assignment']->id,
            'trimester' => 1,
            'p1' => 0,
            'p2' => 10,
            'mac' => 20,
        ]);

        $this->actingAs($data['studentUser'])
            ->get(route('student.portal.scores'))
            ->assertOk()
            ->assertSee('10,00')
            ->assertSee('text-primary', false);
    }

    public function test_professor_cannot_change_another_teachers_assignment_by_url(): void
    {
        $data = $this->createPortalData();

        $this->actingAs($data['professorUser'])
            ->post(route('professor.portal.scores.store', $data['otherAssignment']), [
                'trimester' => 1,
                'scores' => [
                    [
                        'registration_id' => $data['otherRegistration']->id,
                        'p1' => 15,
                        'p2' => 12,
                        'mac' => 15,
                    ],
                ],
            ])
            ->assertNotFound();

        $this->assertDatabaseCount('scores', 0);
    }

    public function test_professor_cannot_view_another_teachers_assignment_in_score_filters(): void
    {
        $data = $this->createPortalData();

        $this->actingAs($data['professorUser'])
            ->get(route('professor.portal.scores', [
                'teaching_assignment_id' => $data['otherAssignment']->id,
                'trimester' => 1,
            ]))
            ->assertNotFound();
    }

    public function test_professor_cannot_view_another_teachers_assignment_in_absence_filters(): void
    {
        $data = $this->createPortalData();

        $this->actingAs($data['professorUser'])
            ->get(route('professor.portal.attendance', [
                'teaching_assignment_id' => $data['otherAssignment']->id,
                'date' => '2026-10-20',
            ]))
            ->assertNotFound();
    }

    public function test_professor_cannot_submit_scores_for_a_student_in_another_class(): void
    {
        $data = $this->createPortalData();

        $this->actingAs($data['professorUser'])
            ->post(route('professor.portal.scores.store', $data['assignment']), [
                'trimester' => 1,
                'scores' => [
                    [
                        'registration_id' => $data['otherRegistration']->id,
                        'p1' => 15,
                        'p2' => 12,
                        'mac' => 15,
                    ],
                ],
            ])
            ->assertSessionHasErrors('scores.0.registration_id');

        $this->assertDatabaseCount('scores', 0);
    }

    public function test_professor_cannot_submit_a_score_above_twenty(): void
    {
        $data = $this->createPortalData();

        $this->actingAs($data['professorUser'])
            ->post(route('professor.portal.scores.store', $data['assignment']), [
                'trimester' => 1,
                'scores' => [
                    [
                        'registration_id' => $data['registration']->id,
                        'p1' => 20.01,
                        'p2' => 12,
                        'mac' => 15,
                    ],
                ],
            ])
            ->assertSessionHasErrors('scores.0.p1');

        $this->assertDatabaseCount('scores', 0);
    }

    public function test_professor_can_mark_and_consult_attendance_for_an_owned_assignment(): void
    {
        $data = $this->createPortalData();

        $this->actingAs($data['professorUser'])
            ->post(route('professor.portal.attendance.store', $data['assignment']), [
                'date' => '2026-10-20',
                'absent_registration_ids' => [$data['registration']->id],
                'justified' => [$data['registration']->id => '1'],
            ])
            ->assertRedirect(route('professor.portal.attendance', [
                'teaching_assignment_id' => $data['assignment']->id,
                'date' => '2026-10-20',
            ]));

        $attendance = Attendance::query()
            ->where('registration_id', $data['registration']->id)
            ->where('teaching_assignment_id', $data['assignment']->id)
            ->whereDate('date', '2026-10-20')
            ->firstOrFail();
        $this->assertModelExists($attendance);
        $this->assertTrue($attendance->justified);

        $this->get(route('professor.portal.attendance', [
            'teaching_assignment_id' => $data['assignment']->id,
            'date' => '2026-10-20',
        ]))
            ->assertOk()
            ->assertSee('Aluno do Professor')
            ->assertSee('20/10/2026')
            ->assertSee('Justificada')
            ->assertDontSee('Aluno Alheio');
    }

    public function test_professor_cannot_mark_attendance_for_a_student_in_another_class(): void
    {
        $data = $this->createPortalData();

        $this->actingAs($data['professorUser'])
            ->post(route('professor.portal.attendance.store', $data['assignment']), [
                'date' => '2026-10-20',
                'absent_registration_ids' => [$data['otherRegistration']->id],
            ])
            ->assertSessionHasErrors('absent_registration_ids.0');

        $this->assertDatabaseCount('attendances', 0);
    }

    public function test_professor_can_download_a_grade_sheet_only_for_an_owned_class(): void
    {
        $data = $this->createPortalData();

        $this->actingAs($data['professorUser'])
            ->get(route('professor.portal.gradeSheet.pdf', [
                'academic_year_id' => $data['academicYear']->id,
                'school_class_id' => $data['schoolClass']->id,
            ]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->get(route('professor.portal.gradeSheet.pdf', [
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $data['otherClass']->id,
        ]))->assertNotFound();
    }

    public function test_professor_grade_sheet_page_shows_only_owned_subjects_and_class_results(): void
    {
        $data = $this->createPortalData();

        $this->actingAs($data['professorUser'])
            ->get(route('professor.portal.gradeSheet'))
            ->assertOk()
            ->assertSee('Turma do Professor')
            ->assertDontSee('Turma Alheia');

        $this->get(route('professor.portal.gradeSheet', [
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $data['schoolClass']->id,
        ]))
            ->assertOk()
            ->assertSee('Aluno do Professor')
            ->assertSee('Disciplina do Professor')
            ->assertSee('1.º tri.')
            ->assertSee('Incompleto')
            ->assertDontSee('Disciplina Alheia')
            ->assertDontSee('Aluno Alheio');
    }

    /**
     * @return array{
     *     professorUser: User,
     *     studentUser: User,
     *     academicYear: AcademicYear,
     *     schoolClass: SchoolClass,
     *     otherClass: SchoolClass,
     *     assignment: TeachingAssignment,
     *     otherAssignment: TeachingAssignment,
     *     registration: Registration,
     *     otherRegistration: Registration
     * }
     */
    private function createPortalData(): array
    {
        $course = Course::create(['courseCode' => 'PORTAL', 'courseName' => 'Curso Portal']);
        $classLevel = ClassLevel::create(['classLevelName' => '10.ª Classe']);
        $academicYear = AcademicYear::query()->firstOrCreate(['designation' => '2026/2027']);
        $subject = Subject::create(['name' => 'Disciplina do Professor', 'code' => 'PORTAL-OWN']);
        $otherSubject = Subject::create(['name' => 'Disciplina Alheia', 'code' => 'PORTAL-OTHER']);
        $professorUser = User::factory()->create([
            'username' => 'professor.portal@example.com',
            'role' => 'professor',
        ]);
        $professor = Professor::create([
            'user_id' => $professorUser->id,
            'subject_id' => $subject->id,
            'fullName' => 'Professor do Portal',
            'employeeNumber' => 'PORTAL-001',
            'idCard' => 'PORTAL-PROF-001',
            'phone' => '923100900',
        ]);
        $otherProfessor = Professor::create([
            'subject_id' => $otherSubject->id,
            'fullName' => 'Outro Professor',
            'idCard' => 'PORTAL-PROF-002',
        ]);
        $schoolClass = SchoolClass::create([
            'className' => 'Turma do Professor',
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'period' => 'manha',
        ]);
        $otherClass = SchoolClass::create([
            'className' => 'Turma Alheia',
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'period' => 'tarde',
        ]);
        $assignment = TeachingAssignment::create([
            'professor_id' => $professor->id,
            'subject_id' => $subject->id,
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $academicYear->id,
        ]);
        $otherAssignment = TeachingAssignment::create([
            'professor_id' => $otherProfessor->id,
            'subject_id' => $otherSubject->id,
            'school_class_id' => $otherClass->id,
            'academic_year_id' => $academicYear->id,
        ]);
        $studentUser = User::factory()->create([
            'username' => 'aluno.portal@example.com',
            'role' => 'aluno',
        ]);
        $registration = Registration::create([
            'user_id' => $studentUser->id,
            'fullName' => 'Aluno do Professor',
            'studentId' => 'AL-901',
            'courseId' => $course->id,
            'schoolClassId' => $schoolClass->id,
        ]);
        $otherRegistration = Registration::create([
            'fullName' => 'Aluno Alheio',
            'studentId' => 'AL-902',
            'courseId' => $course->id,
            'schoolClassId' => $otherClass->id,
        ]);

        return compact(
            'professorUser',
            'studentUser',
            'academicYear',
            'schoolClass',
            'otherClass',
            'assignment',
            'otherAssignment',
            'registration',
            'otherRegistration'
        );
    }
}
