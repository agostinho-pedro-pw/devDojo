<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Curriculum;
use App\Models\Enrollment;
use App\Models\Professor;
use App\Models\Registration;
use App\Models\Room;
use App\Models\SchoolClass;
use App\Models\Score;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use App\Models\YearResult;
use Database\Seeders\StudentUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudentPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_direct_registration_creates_a_student_account(): void
    {
        $data = $this->createAcademicData('A', '2026/2027');
        $secretary = User::factory()->create(['role' => 'secretaria']);

        $this->actingAs($secretary)
            ->post(route('registrations.store'), [
                'fullName' => 'Aluno Directo',
                'email' => 'aluno.directo@example.com',
                'courseId' => $data['course']->id,
                'class_level_id' => $data['classLevel']->classLevelId,
                'schoolClassId' => $data['schoolClass']->id,
                'period' => 'manha',
            ])
            ->assertRedirect(route('registrations.index'));

        $registration = Registration::query()->where('email', 'aluno.directo@example.com')->firstOrFail();
        $user = $registration->user;

        $this->assertNotNull($user);
        $this->assertSame('aluno', $user->role);
        $this->assertSame($registration->id, $user->registration->id);
        $this->assertTrue(Hash::check('Aluno@2026', $user->password));
    }

    public function test_accepting_an_enrollment_creates_and_links_the_student_account(): void
    {
        $data = $this->createAcademicData('B', '2026/2027');
        $enrollment = Enrollment::factory()->create([
            'fullName' => 'Aluno da Candidatura',
            'email' => 'candidato@example.com',
            'course_id' => $data['course']->id,
            'academic_year_id' => $data['academicYear']->id,
            'status' => Enrollment::APPROVED_STATUS,
        ]);
        $enrollment->payment()->update(['status' => 'pago']);
        $secretary = User::factory()->create(['role' => 'secretaria']);

        $this->actingAs($secretary)
            ->post(route('registrations.store'), [
                'enrollment' => $enrollment->id,
                'courseId' => $data['course']->id,
                'class_level_id' => $data['classLevel']->classLevelId,
                'schoolClassId' => $data['schoolClass']->id,
                'period' => 'manha',
            ])
            ->assertRedirect(route('registrations.index'));

        $registration = Registration::query()->where('email', 'candidato@example.com')->firstOrFail();
        $this->assertSame('aluno', $registration->user->role);
        $this->assertTrue(Hash::check('Aluno@2026', $registration->user->password));
        $this->assertSame(Enrollment::APPROVED_STATUS, $enrollment->fresh()->status);
        $this->assertSame($enrollment->id, $registration->enrollment_id);
    }

    public function test_enrollment_is_not_created_when_its_email_belongs_to_another_account(): void
    {
        $data = $this->createAcademicData('C', '2026/2027');
        $enrollment = Enrollment::factory()->create([
            'email' => 'secretaria@example.com',
            'course_id' => $data['course']->id,
            'academic_year_id' => $data['academicYear']->id,
            'status' => Enrollment::APPROVED_STATUS,
        ]);
        $enrollment->payment()->update(['status' => 'pago']);
        User::factory()->create([
            'username' => 'secretaria@example.com',
            'role' => 'secretaria',
        ]);
        $secretary = User::factory()->create(['role' => 'secretaria']);

        $this->actingAs($secretary)
            ->post(route('registrations.store'), [
                'enrollment' => $enrollment->id,
                'courseId' => $data['course']->id,
                'class_level_id' => $data['classLevel']->classLevelId,
                'schoolClassId' => $data['schoolClass']->id,
                'period' => 'manha',
            ])
            ->assertSessionHasErrors([
                'email' => 'Este email já está associado a outra conta.',
            ]);

        $this->assertDatabaseMissing('registrations', ['idCard' => $enrollment->idCard]);
        $this->assertSame(Enrollment::APPROVED_STATUS, $enrollment->fresh()->status);
    }

    public function test_student_portal_only_shows_the_authenticated_students_data(): void
    {
        $ownData = $this->createAcademicData('D', '2026/2027');
        $otherData = $this->createAcademicData('E', '2027/2028');
        $own = $this->createStudent($ownData, 'aluno.portal@example.com', 'Aluno do Portal', 'AL-10126');
        $other = $this->createStudent(
            $otherData,
            'outro.aluno@example.com',
            'Aluno de Outra Turma',
            'AL-10226'
        );
        Score::create([
            'registration_id' => $own['registration']->id,
            'teaching_assignment_id' => $ownData['assignment']->id,
            'trimester' => 1,
            'p1' => 17,
            'p2' => 18,
            'mac' => 17.5,
        ]);
        Score::create([
            'registration_id' => $other['registration']->id,
            'teaching_assignment_id' => $otherData['assignment']->id,
            'trimester' => 1,
            'p1' => 5,
            'p2' => 6,
            'mac' => 5.5,
        ]);
        Attendance::create([
            'registration_id' => $own['registration']->id,
            'teaching_assignment_id' => $ownData['assignment']->id,
            'date' => '2026-10-01',
            'justified' => false,
        ]);
        Attendance::create([
            'registration_id' => $other['registration']->id,
            'teaching_assignment_id' => $otherData['assignment']->id,
            'date' => '2026-10-02',
            'justified' => false,
        ]);

        $this->actingAs($own['user'])
            ->get(route('student.portal.profile', ['registration_id' => $other['registration']->id]))
            ->assertOk()
            ->assertSee('Meus dados')
            ->assertSee('Aluno do Portal')
            ->assertSee('Curso D')
            ->assertSee('10.ª Classe')
            ->assertSee('Turma D')
            ->assertSee('Sala D')
            ->assertSee('Manhã')
            ->assertSee('Total de faltas')
            ->assertSee('17,50')
            ->assertDontSee('Aluno de Outra Turma')
            ->assertDontSee('Disciplina E')
            ->assertDontSee('5,50');

        $this->get(route('student.portal.index'))
            ->assertRedirectToRoute('student.portal.profile');

        $this->get(route('registrations.show', $other['registration']))->assertForbidden();
    }

    public function test_student_portal_sections_are_separate_and_show_only_their_own_data(): void
    {
        $ownData = $this->createAcademicData('D', '2026/2027');
        $otherData = $this->createAcademicData('E', '2027/2028');
        $own = $this->createStudent($ownData, 'aluno.seccoes@example.com', 'Aluno das Secções', 'AL-20126');
        $other = $this->createStudent(
            $otherData,
            'outro.seccoes@example.com',
            'Aluno de Outra Turma',
            'AL-20226'
        );
        Score::create([
            'registration_id' => $own['registration']->id,
            'teaching_assignment_id' => $ownData['assignment']->id,
            'trimester' => 1,
            'p1' => 17,
            'p2' => 18,
            'mac' => 17.5,
        ]);
        Score::create([
            'registration_id' => $other['registration']->id,
            'teaching_assignment_id' => $otherData['assignment']->id,
            'trimester' => 1,
            'p1' => 5,
            'p2' => 6,
            'mac' => 5.5,
        ]);
        Attendance::create([
            'registration_id' => $own['registration']->id,
            'teaching_assignment_id' => $ownData['assignment']->id,
            'date' => '2026-10-01',
            'justified' => false,
        ]);
        Attendance::create([
            'registration_id' => $other['registration']->id,
            'teaching_assignment_id' => $otherData['assignment']->id,
            'date' => '2026-10-02',
            'justified' => false,
        ]);

        $pages = [
            'student.portal.profile' => 'Meus dados',
            'student.portal.scores' => 'Minhas notas',
            'student.portal.gradeSheet' => 'Médias finais e resultado',
            'student.portal.attendance' => 'Registos de faltas agrupados',
        ];

        foreach ($pages as $routeName => $heading) {
            $this->actingAs($own['user'])
                ->get(route($routeName, ['registration_id' => $other['registration']->id]))
                ->assertOk()
                ->assertSee($heading)
                ->assertSee('class="nav-link active"', false)
                ->assertSee('href="'.route($routeName).'"', false)
                ->assertDontSee('Aluno de Outra Turma')
                ->assertDontSee('Disciplina E')
                ->assertDontSee('5,50');
        }

        $this->get(route('student.portal.scores'))
            ->assertSee('Disciplina D')
            ->assertSee('17,50');
        $this->get(route('student.portal.gradeSheet'))
            ->assertSee('Disciplina D')
            ->assertSee('Resultado anual')
            ->assertSee('Descarregar PDF')
            ->assertSee(route('student.portal.reportCard', [
                'academic_year_id' => $ownData['academicYear']->id,
            ]), false);
        $this->get('/student/portal/report-cards')->assertNotFound();
        $this->get(route('student.portal.attendance'))
            ->assertSee('01/10/2026')
            ->assertSeeInOrder(['<span class="badge bg-primary">', '1', 'falta', '</span>'], false);
    }

    public function test_student_scores_show_three_trimester_card_groups_and_nnl_for_missing_notes(): void
    {
        $data = $this->createAcademicData('N', '2026/2027');
        $student = $this->createStudent($data, 'aluno.notas@example.com', 'Aluno das Notas', 'AL-30126');
        Score::create([
            'registration_id' => $student['registration']->id,
            'teaching_assignment_id' => $data['assignment']->id,
            'trimester' => 1,
            'p1' => 11,
            'mac' => 13,
        ]);
        Score::create([
            'registration_id' => $student['registration']->id,
            'teaching_assignment_id' => $data['assignment']->id,
            'trimester' => 2,
            'p1' => 9,
            'p2' => 11,
            'mac' => 10,
        ]);
        Score::create([
            'registration_id' => $student['registration']->id,
            'teaching_assignment_id' => $data['assignment']->id,
            'trimester' => 3,
            'p1' => 8,
            'p2' => 8,
            'mac' => 8,
        ]);

        $this->actingAs($student['user'])
            ->get(route('student.portal.scores'))
            ->assertOk()
            ->assertSee('Aluno das Notas')
            ->assertSee('AL-30126')
            ->assertSee('NNL')
            ->assertSee('Nota Não Lançada')
            ->assertSee('P1')
            ->assertSee('P2')
            ->assertSee('MAC')
            ->assertSee('Média')
            ->assertSee('I Trimestre')
            ->assertSee('II Trimestre')
            ->assertSee('III Trimestre')
            ->assertSee('8,00')
            ->assertSee('10,00')
            ->assertSee('text-danger', false)
            ->assertSee('text-primary', false)
            ->assertDontSee('2026/2027')
            ->assertSee('col-12 col-lg-4', false);
    }

    public function test_student_average_counts_missing_scores_as_zero_and_grade_sheet_stays_in_course(): void
    {
        $data = $this->createAcademicData('P', '2026/2027');
        $student = $this->createStudent($data, 'aluno.parcial@example.com', 'Aluno Parcial', 'AL-40126');
        Score::create([
            'registration_id' => $student['registration']->id,
            'teaching_assignment_id' => $data['assignment']->id,
            'trimester' => 1,
            'p1' => 15,
        ]);
        YearResult::create([
            'registration_id' => $student['registration']->id,
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $data['schoolClass']->id,
            'result' => YearResult::FAILED,
            'confirmed_at' => now(),
        ]);

        $this->actingAs($student['user'])
            ->get(route('student.portal.profile'))
            ->assertOk()
            ->assertSee('5,00');

        $this->get(route('student.portal.scores'))
            ->assertOk()
            ->assertSee('5,00')
            ->assertSee('NNL')
            ->assertSee('text-danger', false);

        $this->get(route('student.portal.gradeSheet'))
            ->assertOk()
            ->assertSee('5,00')
            ->assertSee('0,00')
            ->assertSee('Em curso')
            ->assertDontSee('NNL')
            ->assertDontSee('Reprovado');
    }

    public function test_student_without_scores_has_a_zero_general_average(): void
    {
        $data = $this->createAcademicData('Q', '2026/2027');
        $student = $this->createStudent($data, 'aluno.semnotas@example.com', 'Aluno Sem Notas', 'AL-50126');

        $this->actingAs($student['user'])
            ->get(route('student.portal.profile'))
            ->assertOk()
            ->assertSee('0,00')
            ->assertSee('text-danger', false);

        $this->get(route('student.portal.gradeSheet'))
            ->assertOk()
            ->assertSee('0,00')
            ->assertSee('Em curso')
            ->assertDontSee('NNL');
    }

    public function test_student_can_download_only_their_own_report_card(): void
    {
        $ownData = $this->createAcademicData('F', '2026/2027');
        $otherData = $this->createAcademicData('G', '2027/2028');
        $own = $this->createStudent($ownData, 'aluno.pdf@example.com', 'Aluno PDF', 'AL-10326');
        $other = $this->createStudent(
            $otherData,
            'outro.pdf@example.com',
            'Outro Aluno PDF',
            'AL-10426'
        );

        $response = $this->actingAs($own['user'])
            ->get(route('student.portal.reportCard', [
                'academic_year_id' => $ownData['academicYear']->id,
                'registration_id' => $other['registration']->id,
            ]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->assertStringContainsString(
            $own['registration']->studentId,
            $response->headers->get('content-disposition')
        );
        $this->assertStringNotContainsString(
            $other['registration']->studentId,
            $response->headers->get('content-disposition')
        );

        $this->get(route('student.portal.reportCard', [
            'academic_year_id' => $otherData['academicYear']->id,
        ]))->assertForbidden();
    }

    public function test_student_cannot_change_password_and_keeps_profile_and_logout_access(): void
    {
        $user = User::factory()->create([
            'username' => 'aluno.password@example.com',
            'role' => 'aluno',
            'password' => 'Aluno@2026',
        ]);

        $this->actingAs($user)
            ->get(route('admin.profile'))
            ->assertOk()
            ->assertSee('Perfil')
            ->assertSee('Sair')
            ->assertDontSee('Definições')
            ->assertDontSee('Alterar palavra-passe');

        $this->get('/settings')->assertForbidden();
        $this->post('/settings/password', [
            'current_password' => 'Aluno@2026',
            'password' => 'NovaSenha@2026',
            'password_confirmation' => 'NovaSenha@2026',
        ])->assertForbidden();

        $this->assertTrue(Hash::check('Aluno@2026', $user->fresh()->password));

        $this->get(route('admin.help'))->assertForbidden();
        $this->get(route('dashboard'))->assertForbidden();
        $this->get(route('registrations.index'))->assertForbidden();
        $this->get(route('professor.portal.index'))->assertForbidden();

        $this->post(route('logout'))
            ->assertRedirect(route('homePage'));
        $this->assertGuest();
    }

    public function test_student_seeder_links_an_account_to_a_registration_with_scores(): void
    {
        $data = $this->createAcademicData('H', '2026/2027');
        $student = $this->createStudent(
            $data,
            'aluno@sgschool.com',
            'Aluno Semeado',
            'AL-00126'
        );
        $existingPassword = $student['user']->password;
        Score::create([
            'registration_id' => $student['registration']->id,
            'teaching_assignment_id' => $data['assignment']->id,
            'trimester' => 1,
            'p1' => 13,
            'p2' => 15,
            'mac' => 14,
        ]);

        $this->seed(StudentUserSeeder::class);

        $user = User::query()->where('username', 'aluno@sgschool.com')->firstOrFail();
        $this->assertSame('aluno', $user->role);
        $this->assertSame($student['registration']->id, $user->registration->id);
        $this->assertSame('aluno@sgschool.com', $user->registration->email);
        $this->assertSame($existingPassword, $user->password);
        $this->assertTrue($user->registration->scores()->exists());
    }

    public function test_student_seeder_preserves_luis_account_credentials_and_registration_email(): void
    {
        $data = $this->createAcademicData('I', '2026/2027');
        $student = $this->createStudent(
            $data,
            'luis.afonso@example.test',
            'Luís Afonso',
            'AL-00126'
        );
        $student['user']->username = 'aluno@sgschool.com';
        $student['user']->password = 'Preserve@2026';
        $student['user']->save();

        $this->seed(StudentUserSeeder::class);

        $student['user']->refresh();
        $student['registration']->refresh();

        $this->assertSame('Luís Afonso', $student['user']->name);
        $this->assertSame('aluno@sgschool.com', $student['user']->username);
        $this->assertTrue(Hash::check('Preserve@2026', $student['user']->password));
        $this->assertSame('luis.afonso@example.test', $student['registration']->email);
        $this->assertSame($student['user']->id, $student['registration']->user_id);
    }

    /**
     * @return array{
     *     course: Course,
     *     classLevel: ClassLevel,
     *     academicYear: AcademicYear,
     *     schoolClass: SchoolClass,
     *     assignment: TeachingAssignment
     * }
     */
    private function createAcademicData(string $suffix, string $year): array
    {
        $course = Course::create([
            'courseCode' => 'C-'.$suffix,
            'courseName' => 'Curso '.$suffix,
        ]);
        $classLevel = ClassLevel::create(['classLevelName' => '10.ª Classe']);
        $academicYear = $year === '2026/2027'
            ? AcademicYear::query()->firstOrCreate(['designation' => $year])
            : AcademicYear::create(['designation' => $year]);
        $subject = Subject::create([
            'name' => 'Disciplina '.$suffix,
            'code' => 'MAT-'.$suffix,
        ]);
        $schoolClass = SchoolClass::create([
            'className' => 'Turma '.$suffix,
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'period' => 'manha',
            'academic_year_id' => $academicYear->id,
            'room_id' => Room::create([
                'designation' => 'Sala '.$suffix,
                'capacity' => 30,
            ])->room_id,
        ]);
        $professor = Professor::create([
            'subject_id' => $subject->id,
            'fullName' => 'Professor '.$suffix,
            'idCard' => 'PROF-'.$suffix,
        ]);
        $assignment = TeachingAssignment::create([
            'professor_id' => $professor->id,
            'subject_id' => $subject->id,
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $academicYear->id,
        ]);
        Curriculum::create([
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'subject_id' => $subject->id,
        ]);

        return compact('course', 'classLevel', 'academicYear', 'schoolClass', 'assignment');
    }

    /**
     * @param  array{course: Course, schoolClass: SchoolClass}  $academicData
     * @return array{user: User, registration: Registration}
     */
    private function createStudent(
        array $academicData,
        string $email,
        string $name,
        string $studentId
    ): array {
        $user = User::factory()->create([
            'name' => $name,
            'username' => $email,
            'role' => 'aluno',
        ]);
        $registration = Registration::create([
            'user_id' => $user->id,
            'fullName' => $name,
            'studentId' => $studentId,
            'courseId' => $academicData['course']->id,
            'schoolClassId' => $academicData['schoolClass']->id,
            'email' => $email,
        ]);

        return compact('user', 'registration');
    }
}
