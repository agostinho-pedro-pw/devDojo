<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Enrollment;
use App\Models\Registration;
use App\Models\SchoolClass;
use App\Models\User;
use Database\Factories\AngolanStudentIdentity;
use Database\Seeders\DemoStudentIdentitySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class DemoStudentDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_factories_generate_unique_angolan_student_identities(): void
    {
        AcademicYear::query()->create(['designation' => '2026/2027']);
        SchoolClass::factory()->create([
            'academic_year_id' => AcademicYear::query()->where('designation', '2026/2027')->value('id'),
        ]);

        $enrollments = Enrollment::factory()->count(10)->make();
        $registrations = Registration::factory()->count(10)->make();
        $users = User::factory()->count(5)->make();
        $identities = $enrollments->concat($registrations);

        $this->assertCount(20, $identities->pluck('fullName')->unique());
        $this->assertCount(20, $identities->pluck('email')->unique());
        $this->assertCount(5, $users->pluck('name')->unique());
        $this->assertCount(5, $users->pluck('username')->unique());

        $maleNames = [
            'Francisco', 'João', 'Manuel', 'António', 'Pedro', 'Domingos', 'Paulo', 'José', 'Luís', 'Agostinho',
        ];

        foreach ($identities as $identity) {
            $givenName = Str::before($identity->fullName, ' ');
            $nameParts = explode(' ', $identity->fullName);

            $this->assertSame(in_array($givenName, $maleNames, true) ? 'Masculino' : 'Feminino', $identity->gender);
            $this->assertMatchesRegularExpression('/^\d{9}LA\d{3}$/', $identity->idCard);
            $this->assertMatchesRegularExpression('/^9\d{8}$/', $identity->phone);
            $this->assertStringContainsString(Str::slug($identity->fullName, '.'), $identity->email);
            $this->assertNotSame($nameParts[1], $nameParts[2]);
        }

        foreach ([20, 40, 60, 80, 100] as $sequence) {
            $nameParts = explode(' ', AngolanStudentIdentity::forSequence($sequence)['fullName']);

            $this->assertNotSame($nameParts[1], $nameParts[2]);
        }

        foreach ($registrations as $registration) {
            $surname = Str::afterLast($registration->fullName, ' ');

            $this->assertStringEndsWith($surname, $registration->fatherName);
            $this->assertStringEndsWith($surname, $registration->motherName);
        }
    }

    public function test_seeder_updates_only_demo_people_and_preserves_accounts_and_related_records(): void
    {
        $firstEnrollment = $this->createEnrollment(
            'aluno@sgschool.com',
            'Ana Manuel',
            'CAND-00126',
            'Masculino'
        );
        $secondEnrollment = $this->createEnrollment(
            'candidato.002@sgschool.test',
            'Aluno 002',
            'CAND-00226',
            'Feminino'
        );
        $thirdEnrollment = $this->createEnrollment(
            'candidato.003@sgschool.test',
            'Aluno 003',
            'CAND-00326',
            'Masculino'
        );
        $manualEnrollment = $this->createEnrollment(
            'agostinho@example.test',
            'Agostinho Pedro Francisco',
            'CAND-10126',
            'Masculino'
        );

        $firstPassword = Hash::make('preserve-first-password');
        $firstUser = User::factory()->create([
            'name' => 'Ana Manuel',
            'username' => 'aluno@sgschool.com',
            'password' => $firstPassword,
        ]);
        $secondUser = User::factory()->create([
            'name' => 'Aluno 002',
            'username' => 'candidato.002@sgschool.test',
            'role' => 'aluno',
        ]);
        $luisUser = User::factory()->create([
            'name' => 'Luís Afonso',
            'username' => 'luis.afonso@sgschool.test',
            'role' => 'aluno',
        ]);
        $manualUser = User::factory()->create([
            'name' => 'Agostinho Pedro Francisco',
            'username' => 'agostinho@example.test',
            'role' => 'aluno',
        ]);

        $firstRegistration = $this->createRegistration($firstEnrollment, $firstUser, 'AL-00126');
        $secondRegistration = $this->createRegistration($secondEnrollment, $secondUser, 'AL-00226');
        $thirdRegistration = $this->createRegistration($thirdEnrollment, $luisUser, 'AL-00326');
        $manualRegistration = $this->createRegistration($manualEnrollment, $manualUser, 'AL-10126');

        $this->seed(DemoStudentIdentitySeeder::class);
        $this->seed(DemoStudentIdentitySeeder::class);

        $firstEnrollment->refresh();
        $firstRegistration->refresh();
        $firstUser->refresh();

        $this->assertSame('Francisco Afonso Manuel', $firstEnrollment->fullName);
        $this->assertSame('Masculino', $firstEnrollment->gender);
        $this->assertSame('francisco.afonso.manuel001@sgschool.test', $firstEnrollment->email);
        $this->assertSame('AL-00126', $firstRegistration->studentId);
        $this->assertSame('CAND-00126', $firstEnrollment->enrollmentCode);
        $this->assertSame($firstEnrollment->fullName, $firstRegistration->fullName);
        $this->assertSame('João Manuel', $firstRegistration->fatherName);
        $this->assertSame('Maria Manuel', $firstRegistration->motherName);
        $this->assertSame('aluno@sgschool.com', $firstUser->username);
        $this->assertTrue(Hash::check('preserve-first-password', $firstUser->password));

        $this->assertSame('Maria Afonso Domingos', $secondRegistration->refresh()->fullName);
        $this->assertSame('Maria Afonso Domingos', $secondUser->refresh()->name);
        $this->assertSame('João Afonso António', $thirdRegistration->refresh()->fullName);
        $this->assertSame('Luís Afonso', $luisUser->refresh()->name);

        $this->assertSame('Agostinho Pedro Francisco', $manualEnrollment->refresh()->fullName);
        $this->assertSame('Agostinho Pedro Francisco', $manualRegistration->refresh()->fullName);
        $this->assertSame('Agostinho Pedro Francisco', $manualUser->refresh()->name);
        $this->assertDatabaseCount('enrollments', 4);
        $this->assertDatabaseCount('registrations', 4);
        $this->assertDatabaseCount('payments', 4);
    }

    private function createEnrollment(string $email, string $fullName, string $code, string $gender): Enrollment
    {
        $enrollment = new Enrollment;
        $enrollment->fill([
            'fullName' => $fullName,
            'dateOfBirth' => '2009-04-12',
            'phone' => '923000001',
            'email' => $email,
            'gender' => $gender,
            'idCard' => '100000001LA001',
            'status' => Enrollment::APPROVED_STATUS,
        ]);
        $enrollment->enrollmentCode = $code;
        $enrollment->save();

        return $enrollment;
    }

    private function createRegistration(Enrollment $enrollment, User $user, string $studentId): Registration
    {
        return Registration::query()->create([
            'user_id' => $user->id,
            'enrollment_id' => $enrollment->id,
            'fullName' => $enrollment->fullName,
            'studentId' => $studentId,
            'email' => $enrollment->email,
            'gender' => $enrollment->gender,
        ]);
    }
}
