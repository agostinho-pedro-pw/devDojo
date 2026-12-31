<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Registration;
use App\Models\SchoolClass;
use App\Models\Score;
use App\Models\User;
use App\Models\YearResult;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_data_is_linked_and_can_be_seeded_twice_without_duplicates(): void
    {
        $this->seed();
        $this->seed();

        $student = User::query()->where('username', 'aluno@sgschool.com')->firstOrFail();
        $professor = User::query()->where('username', 'professor@sgschool.com')->firstOrFail();
        $admin = User::query()->where('username', 'admin@sgschool.com')->firstOrFail();
        $secretary = User::query()->where('username', 'secretaria@sgschool.com')->firstOrFail();
        $registration = Registration::query()->where('studentId', 'AL-00126')->firstOrFail();
        $academicYear = AcademicYear::query()->where('designation', '2026/2027')->firstOrFail();

        $this->assertSame($student->id, $registration->user_id);
        $this->assertSame($registration->courseId, $registration->schoolClass->course_id);
        $this->assertSame('admin', $admin->role);
        $this->assertSame('secretaria', $secretary->role);
        $this->assertSame('professor', $professor->role);
        $this->assertTrue($professor->professor->teachingAssignments()->exists());
        $this->assertSame('António Manuel', $professor->professor->fullName);
        $this->assertSame('PROF-TESTE-001', $professor->professor->employeeNumber);
        $this->assertSame('aluno', $student->role);
        $this->assertTrue(Hash::check('Admin@2026', $admin->password));
        $this->assertTrue(Hash::check('Secretaria@2026', $secretary->password));
        $this->assertTrue(Hash::check('Aluno@2026', $student->password));
        $this->assertTrue(Hash::check('Professor@2026', $professor->password));
        $this->assertDatabaseCount('academic_years', 1);
        $this->assertSame(0, AcademicYear::query()->where('designation', '<>', '2026/2027')->count());
        foreach (['enrollments', 'school_classes', 'registrations', 'teaching_assignments', 'year_results'] as $table) {
            $this->assertDatabaseHas($table, ['academic_year_id' => $academicYear->id]);
            $this->assertSame(0, DB::table($table)
                ->where('academic_year_id', '<>', $academicYear->id)
                ->count());
        }
        $this->assertSame(11, Score::query()->count());
        $this->assertSame(1, Score::query()
            ->where('registration_id', $registration->id)
            ->whereNull('p1')
            ->count());
        $this->assertSame(1, Score::query()
            ->where('registration_id', $registration->id)
            ->whereNull('p2')
            ->count());
        $this->assertSame(1, YearResult::query()->count());
        $this->assertSame(
            $registration->schoolClassId,
            YearResult::factory()->make([
                'registration_id' => $registration->id,
                'academic_year_id' => $registration->schoolClass->yearResults()->value('academic_year_id'),
            ])->school_class_id
        );
        $this->assertSame(20, Registration::query()->count());
        $this->assertSame(
            array_map(
                fn (int $number): string => sprintf('AL-%03d%s', $number, now()->format('y')),
                range(1, 20)
            ),
            Registration::query()->orderBy('id')->pluck('studentId')->all()
        );
        $this->assertSame('INF 10.ª A M', $registration->schoolClass->className);
        $this->assertSame(3, $professor->professor->teachingAssignments()
            ->where('school_class_id', $registration->schoolClassId)
            ->count());
        $this->assertSame(10, Registration::query()
            ->where('schoolClassId', $registration->schoolClassId)
            ->count());
        $this->assertSame(10, Registration::query()
            ->where('schoolClassId', SchoolClass::query()->where('className', 'INF 10.ª B T')->value('id'))
            ->count());
        $this->assertDatabaseCount('courses', 1);
        $this->assertDatabaseCount('school_classes', 2);
        $this->assertDatabaseCount('rooms', 1);
        $this->assertDatabaseCount('professors', 1);
        $this->assertDatabaseCount('enrollments', 1);
        $this->assertDatabaseCount('payments', 1);
        $this->assertDatabaseCount('attendances', 3);
    }
}
