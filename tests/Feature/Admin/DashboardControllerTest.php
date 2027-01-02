<?php

namespace Tests\Feature\Admin;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Professor;
use App\Models\Registration;
use App\Models\Room;
use App\Models\SchoolClass;
use App\Models\Score;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_uses_only_current_academic_year_data(): void
    {
        $previousAcademicYear = AcademicYear::create(['designation' => '2025/2026']);
        $currentAcademicYear = AcademicYear::query()->firstOrCreate(['designation' => '2026/2027']);
        $currentCourse = Course::create([
            'courseCode' => 'INF',
            'courseName' => 'Informática',
        ]);
        $previousCourse = Course::create([
            'courseCode' => 'BIO',
            'courseName' => 'Biologia antiga',
        ]);
        Course::create([
            'courseCode' => 'PROG',
            'courseName' => 'Programação',
        ]);
        $currentRoom = Room::create(['designation' => 'Sala A', 'capacity' => 5]);
        $previousRoom = Room::create(['designation' => 'Sala B', 'capacity' => 5]);
        $currentClass = SchoolClass::create([
            'className' => '10.ª A',
            'course_id' => $currentCourse->id,
            'period' => 'manhã',
            'room_id' => $currentRoom->room_id,
        ]);
        $previousClass = SchoolClass::create([
            'className' => '10.ª B',
            'course_id' => $previousCourse->id,
            'period' => 'manhã',
            'room_id' => $previousRoom->room_id,
        ]);
        $subject = Subject::create(['name' => 'Matemática', 'code' => 'MAT']);
        $currentProfessor = Professor::create([
            'subject_id' => $subject->id,
            'fullName' => 'Professor actual',
            'idCard' => 'ID-1',
            'status' => 'active',
        ]);
        $previousProfessor = Professor::create([
            'subject_id' => $subject->id,
            'fullName' => 'Professor anterior',
            'idCard' => 'ID-2',
            'status' => 'active',
        ]);
        $currentAssignment = TeachingAssignment::create([
            'professor_id' => $currentProfessor->id,
            'subject_id' => $subject->id,
            'school_class_id' => $currentClass->id,
            'academic_year_id' => $currentAcademicYear->id,
        ]);
        $previousAssignment = TeachingAssignment::create([
            'professor_id' => $previousProfessor->id,
            'subject_id' => $subject->id,
            'school_class_id' => $previousClass->id,
            'academic_year_id' => $previousAcademicYear->id,
        ]);

        $currentRegistrations = collect();
        foreach ([
            ['AL-101', 'Feminino'],
            ['AL-102', 'Feminino'],
            ['AL-103', 'Masculino'],
            ['AL-104', 'Masculino'],
        ] as [$studentId, $gender]) {
            $currentRegistrations->push(Registration::create([
                'fullName' => 'Aluno '.$studentId,
                'studentId' => $studentId,
                'courseId' => $currentCourse->id,
                'schoolClassId' => $currentClass->id,
                'gender' => $gender,
            ]));
        }
        $previousRegistration = Registration::create([
            'fullName' => 'Aluno anterior',
            'studentId' => 'AL-201',
            'courseId' => $previousCourse->id,
            'schoolClassId' => $previousClass->id,
            'gender' => 'Masculino',
        ]);
        Score::create([
            'registration_id' => $currentRegistrations->first()->id,
            'teaching_assignment_id' => $currentAssignment->id,
            'trimester' => 1,
            'p1' => 12,
            'p2' => 15,
            'mac' => 18,
        ]);
        Score::create([
            'registration_id' => $previousRegistration->id,
            'teaching_assignment_id' => $previousAssignment->id,
            'trimester' => 1,
            'p1' => 0,
            'p2' => 0,
            'mac' => 0,
        ]);
        Enrollment::create([
            'fullName' => 'Candidatura do ano actual',
            'gender' => 'Feminino',
            'course_id' => $currentCourse->id,
            'courseId2' => $previousCourse->id,
            'academic_year_id' => $currentAcademicYear->id,
            'status' => 'pendente',
        ]);
        Enrollment::create([
            'fullName' => 'Candidatura do ano anterior',
            'gender' => 'Masculino',
            'course_id' => $previousCourse->id,
            'academic_year_id' => $previousAcademicYear->id,
            'status' => 'pendente',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('currentAcademicYear', fn (AcademicYear $year): bool => $year->is($currentAcademicYear))
            ->assertViewHas('totalEnrollments', 1)
            ->assertViewHas('totalRegistrations', 4)
            ->assertViewHas('totalCourses', 3)
            ->assertViewHas('totalSchoolClasses', 1)
            ->assertViewHas('totalProfessors', 1)
            ->assertViewHas('pendingEnrollmentCount', 1)
            ->assertViewHas('pendingPaymentCount', 1)
            ->assertViewHas('nearlyFullClasses', fn (Collection $classes): bool => $classes->count() === 1
                && $classes[0]['occupancyPercentage'] === 80)
            ->assertViewHas('coursePerformanceData', fn (array $data): bool => $data === [
                'labels' => ['Biologia antiga', 'Informática', 'Programação'],
                'values' => [0.0, 15.0, 0.0],
                'hasScores' => [false, true, false],
            ])
            ->assertViewHas('studentProgressData', fn (array $data): bool => $data['values'] === [15.0, null, null])
            ->assertViewHas('applicationsByCourseData', fn (array $data): bool => $data === [
                'labels' => ['Informática'],
                'values' => [1],
            ])
            ->assertViewHas('registrationsByClassData', fn (array $data): bool => $data === [
                'labels' => ['10.ª A · Informática'],
                'values' => [4],
            ])
            ->assertViewHas('registrationsByGender', function (Collection $data): bool {
                $genderCounts = $data->keyBy('gender');

                return $genderCounts->count() === 2
                    && $genderCounts->get('Feminino')['total'] === 2
                    && $genderCounts->get('Masculino')['total'] === 2;
            })
            ->assertSee('coursePerformanceChart')
            ->assertSee('studentProgressChart')
            ->assertSee('applicationsByCourseChart')
            ->assertSee('registrationsByClassChart')
            ->assertSee('Alunos por género')
            ->assertSee('Candidatura do ano actual')
            ->assertDontSee('Candidatura do ano anterior')
            ->assertSee('Biologia antiga')
            ->assertSee('Programação');
    }

    public function test_dashboard_summary_cards_link_to_their_lists(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('<a href="'.route('enrollments.index').'" class="dashboard-card dashboard-stat-link">', false)
            ->assertSee('<a href="'.route('registrations.index').'" class="dashboard-card dashboard-stat-link">', false)
            ->assertSee('<a href="'.route('courses.index').'" class="dashboard-card dashboard-stat-link">', false)
            ->assertSee('<a href="'.route('schoolClasses.index').'" class="dashboard-card dashboard-stat-link">', false)
            ->assertSee('<a href="'.route('professors.index').'" class="dashboard-card dashboard-stat-link">', false);
    }

    public function test_applications_chart_ranks_only_first_course_choices_for_2026_2027(): void
    {
        $academicYear = AcademicYear::query()->firstOrCreate(['designation' => '2026/2027']);
        $popularCourse = Course::create([
            'courseCode' => 'INF',
            'courseName' => 'Informática',
        ]);
        $lessPopularCourse = Course::create([
            'courseCode' => 'BIO',
            'courseName' => 'Biologia',
        ]);

        foreach (range(1, 2) as $number) {
            Enrollment::create([
                'fullName' => 'Candidatura de Informática '.$number,
                'gender' => 'Feminino',
                'course_id' => $popularCourse->id,
                'courseId2' => $lessPopularCourse->id,
                'academic_year_id' => $academicYear->id,
                'status' => 'pendente',
            ]);
        }

        Enrollment::create([
            'fullName' => 'Candidatura de Biologia',
            'gender' => 'Feminino',
            'course_id' => $lessPopularCourse->id,
            'courseId2' => $popularCourse->id,
            'academic_year_id' => $academicYear->id,
            'status' => 'pendente',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Cursos com mais adesão')
            ->assertSee('Candidaturas por curso')
            ->assertDontSee('Inscrições por curso')
            ->assertViewHas('applicationsByCourseData', [
                'labels' => ['Informática', 'Biologia'],
                'values' => [2, 1],
            ]);
    }

    public function test_dashboard_shows_only_the_five_most_recent_applications(): void
    {
        $academicYear = AcademicYear::query()->firstOrCreate(['designation' => '2026/2027']);

        foreach (range(1, 6) as $number) {
            Enrollment::create([
                'fullName' => 'Candidatura '.$number,
                'gender' => 'Feminino',
                'academic_year_id' => $academicYear->id,
                'status' => 'pendente',
            ]);
        }

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('recentEnrollments', function (Collection $enrollments): bool {
                return $enrollments->count() === 5
                    && array_column($enrollments->all(), 'name') === [
                        'Candidatura 6',
                        'Candidatura 5',
                        'Candidatura 4',
                        'Candidatura 3',
                        'Candidatura 2',
                    ];
            })
            ->assertSee('Pendente')
            ->assertDontSee('Candidatura 1');
    }

    public function test_dashboard_displays_approved_applications_as_approved(): void
    {
        $academicYear = AcademicYear::query()->firstOrCreate(['designation' => '2026/2027']);
        $course = Course::create([
            'courseCode' => 'INF',
            'courseName' => 'Informática',
        ]);
        Enrollment::create([
            'fullName' => 'Candidatura aprovada',
            'gender' => 'Feminino',
            'course_id' => $course->id,
            'academic_year_id' => $academicYear->id,
            'status' => Enrollment::APPROVED_STATUS,
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('recentEnrollments', fn (Collection $enrollments): bool => $enrollments
                ->contains(fn (array $enrollment): bool => $enrollment['status'] === 'Aprovada'));
    }

    public function test_dashboard_averages_legacy_mac_and_npt_scores(): void
    {
        $academicYear = AcademicYear::query()->firstOrCreate(['designation' => '2026/2027']);
        $course = Course::create([
            'courseCode' => 'INF',
            'courseName' => 'Informática',
        ]);
        $schoolClass = SchoolClass::create([
            'className' => '10.ª A',
            'course_id' => $course->id,
            'period' => 'manhã',
        ]);
        $subject = Subject::create(['name' => 'Matemática', 'code' => 'MAT']);
        $professor = Professor::create([
            'subject_id' => $subject->id,
            'fullName' => 'Professor',
            'idCard' => 'ID-1',
            'status' => 'active',
        ]);
        $assignment = TeachingAssignment::create([
            'professor_id' => $professor->id,
            'subject_id' => $subject->id,
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $academicYear->id,
        ]);
        $registration = Registration::create([
            'fullName' => 'Aluno',
            'studentId' => 'AL-101',
            'courseId' => $course->id,
            'schoolClassId' => $schoolClass->id,
            'gender' => 'Feminino',
        ]);

        Schema::table('scores', function (Blueprint $table): void {
            $table->dropColumn(['p1', 'p2']);
        });
        DB::table('scores')->insert([
            'registration_id' => $registration->id,
            'teaching_assignment_id' => $assignment->id,
            'trimester' => 1,
            'mac' => 14,
            'npt' => 16,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('coursePerformanceData', [
                'labels' => ['Informática'],
                'values' => [15.0],
                'hasScores' => [true],
            ])
            ->assertViewHas('studentProgressData', fn (array $data): bool => $data['values'] === [15.0, null, null]);
    }

    public function test_dashboard_shows_sem_dados_when_there_is_no_academic_year(): void
    {
        Course::create([
            'courseCode' => 'NOV',
            'courseName' => 'Curso novo',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Sem dados')
            ->assertViewHas('applicationsByCourseData', ['labels' => [], 'values' => []])
            ->assertViewHas('coursePerformanceData', [
                'labels' => ['Curso novo'],
                'values' => [0.0],
                'hasScores' => [false],
            ])
            ->assertViewHas('totalEnrollments', 0)
            ->assertViewHas('totalCourses', 1)
            ->assertSee('Sem notas')
            ->assertSee('Curso novo');
    }
}
