<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Executa os seeders na ordem definida para a escola.
     */
    public function run(): void
    {
        // Mantém a ordem necessária para respeitar as chaves estrangeiras.
        $this->call([
            AdminUserSeeder::class,
            SecretaryUserSeeder::class,
            AcademicYearSeeder::class,
            CourseSeeder::class,
            ClassLevelSeeder::class,
            RoomSeeder::class,
            SchoolClassSeeder::class,
            SubjectSeeder::class,
            ProfessorSeeder::class,
            CurriculumSeeder::class,
            TeachingAssignmentSeeder::class,
            ProfessorUserSeeder::class,
            EnrollmentSeeder::class,
            PaymentSeeder::class,
            RegistrationSeeder::class,
            ProfessorPortalDemoSeeder::class,
            ScoreSeeder::class,
            AttendanceSeeder::class,
            YearResultSeeder::class,
            StudentUserSeeder::class,
        ]);
    }
}
