<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Subject;
use Database\Factories\AngolanStudentIdentity;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $firstStudent = AngolanStudentIdentity::forSequence(1);
        $academicYearId = DB::table('academic_years')->insertGetId([
            'designation' => '2026/2027',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $passwordHashes = [
            'admin@sgschool.com' => Hash::make('Admin@2026'),
            'secretaria@sgschool.com' => Hash::make('Secretary@2026'),
            'professor@sgschool.com' => Hash::make('Professor@2026'),
            'aluno@sgschool.com' => Hash::make('Aluno@2026'),
        ];
        DB::table('users')->insert([
            [
                'name' => 'Administrador',
                'username' => 'admin@sgschool.com',
                'role' => 'admin',
                'password' => $passwordHashes['admin@sgschool.com'],
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Secretaria',
                'username' => 'secretaria@sgschool.com',
                'role' => 'secretaria',
                'password' => $passwordHashes['secretaria@sgschool.com'],
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'António Manuel',
                'username' => 'professor@sgschool.com',
                'role' => 'professor',
                'password' => $passwordHashes['professor@sgschool.com'],
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => $firstStudent['fullName'],
                'username' => 'aluno@sgschool.com',
                'role' => 'aluno',
                'password' => $passwordHashes['aluno@sgschool.com'],
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
        $userIds = DB::table('users')
            ->whereIn('username', array_keys($passwordHashes))
            ->pluck('id', 'username');

        $courseData = [
            ['code' => 'INF', 'name' => 'Informática', 'subjects' => ['Programação', 'Bases de Dados', 'Redes de Computadores'], 'enrollments' => 20, 'students' => 14],
            ['code' => 'CG', 'name' => 'Contabilidade e Gestão', 'subjects' => ['Contabilidade', 'Gestão', 'Economia'], 'enrollments' => 18, 'students' => 12],
            ['code' => 'ENF', 'name' => 'Enfermagem', 'subjects' => ['Anatomia', 'Enfermagem Geral', 'Saúde Pública'], 'enrollments' => 17, 'students' => 12],
            ['code' => 'ACL', 'name' => 'Análises Clínicas', 'subjects' => ['Hematologia', 'Bioquímica', 'Microbiologia'], 'enrollments' => 16, 'students' => 12],
            ['code' => 'ELE', 'name' => 'Electricidade', 'subjects' => ['Circuitos Eléctricos', 'Instalações Eléctricas', 'Máquinas Eléctricas'], 'enrollments' => 15, 'students' => 10],
            ['code' => 'CC', 'name' => 'Construção Civil', 'subjects' => ['Desenho Técnico', 'Materiais de Construção', 'Topografia'], 'enrollments' => 14, 'students' => 10],
        ];
        $otherSubjectCodes = [
            'Hematologia' => 'HEM',
            'Bioquímica' => 'BIOQ',
            'Circuitos Eléctricos' => 'CIR',
            'Instalações Eléctricas' => 'INS',
            'Máquinas Eléctricas' => 'MAQ',
            'Materiais de Construção' => 'MATE',
            'Topografia' => 'TOP',
        ];
        $courseDataByCode = array_column($courseData, null, 'code');

        $courseRows = [];
        foreach ($courseData as $course) {
            $courseRows[] = [
                'courseCode' => $course['code'],
                'courseName' => $course['name'],
                'courseDescription' => 'Curso técnico-profissional.',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('courses')->insert($courseRows);
        $courseIds = DB::table('courses')
            ->whereIn('courseCode', array_column($courseData, 'code'))
            ->pluck('id', 'courseCode');

        $subjectRows = [];
        $subjectCodes = [];
        $subjectCodesByName = [];
        foreach ($courseData as $course) {
            foreach ($course['subjects'] as $index => $name) {
                $code = Subject::CATALOG[$name] ?? $otherSubjectCodes[$name];
                $subjectCodes[] = $code;
                $subjectCodesByName[$name] = $code;
                $subjectRows[] = [
                    'code' => $code,
                    'name' => $name,
                    'description' => 'Disciplina do curso de '.$course['name'].'.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }
        DB::table('subjects')->insert($subjectRows);
        $subjectIds = DB::table('subjects')
            ->whereIn('code', $subjectCodes)
            ->pluck('id', 'code');

        $classLevelId = DB::table('class_levels')->insertGetId([
            'classLevelName' => '10.ª Classe',
            'description' => 'Classe escolar do ensino médio.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $roomRows = [];
        for ($roomNumber = 1; $roomNumber <= 12; $roomNumber++) {
            $roomRows[] = [
                'designation' => sprintf('Sala %02d', $roomNumber),
                'capacity' => 35,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('rooms')->insert($roomRows);
        $roomIds = DB::table('rooms')
            ->whereIn('designation', array_column($roomRows, 'designation'))
            ->pluck('room_id', 'designation');

        $schoolClassRows = [];
        $roomNumber = 1;
        foreach ($courseData as $course) {
            foreach (['A', 'B'] as $index => $letter) {
                $schoolClassRows[] = [
                    'className' => sprintf(
                        '%s 10.ª %s %s',
                        $course['code'],
                        $letter,
                        $index === 0 ? 'M' : 'T'
                    ),
                    'course_id' => $courseIds[$course['code']],
                    'period' => $index === 0 ? 'manha' : 'tarde',
                    'room_id' => $roomIds[sprintf('Sala %02d', $roomNumber)],
                    'class_level_id' => $classLevelId,
                    'academic_year_id' => $academicYearId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                $roomNumber++;
            }
        }
        DB::table('school_classes')->insert($schoolClassRows);
        $classes = DB::table('school_classes')
            ->where('academic_year_id', $academicYearId)
            ->orderBy('id')
            ->get(['id', 'course_id', 'className', 'period']);
        $classIds = [];
        foreach ($classes as $schoolClass) {
            $classIds[$schoolClass->course_id][] = [
                'id' => $schoolClass->id,
                'period' => $schoolClass->period,
            ];
        }

        $professorNames = [
            'António Manuel',
            'Maria Domingos',
            'João Afonso',
            'Rosa Joaquim',
            'Paulo Baptista',
            'Teresa Mateus',
            'Luís Joaquim',
            'Carla António',
            'Pedro Mateus',
            'Isabel Domingos',
        ];
        $professorRows = [];
        foreach ($professorNames as $index => $name) {
            $professorRows[] = [
                'user_id' => $index === 0 ? $userIds['professor@sgschool.com'] : null,
                'subject_id' => $subjectIds[$subjectCodes[$index]],
                'fullName' => $name,
                'employeeNumber' => sprintf('PROF-%04d26', $index + 1),
                'idCard' => sprintf('BI-PROF-%04d', $index + 1),
                'phone' => sprintf('923%06d', $index + 1),
                'email' => $index === 0
                    ? 'professor@sgschool.com'
                    : sprintf('professor%02d@sgschool.test', $index + 1),
                'address' => 'Luanda, Angola',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('professors')->insert($professorRows);
        $professorIds = DB::table('professors')
            ->orderBy('id')
            ->pluck('id')
            ->all();

        $curriculumRows = [];
        $assignmentRows = [];
        $subjectIndex = 0;
        foreach ($courseData as $course) {
            foreach ($course['subjects'] as $index => $name) {
                $subjectId = $subjectIds[$subjectCodes[$subjectIndex]];
                $curriculumRows[] = [
                    'course_id' => $courseIds[$course['code']],
                    'class_level_id' => $classLevelId,
                    'subject_id' => $subjectId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                foreach ($classIds[$courseIds[$course['code']]] as $schoolClass) {
                    $assignmentRows[] = [
                        'professor_id' => $professorIds[$subjectIndex % count($professorIds)],
                        'subject_id' => $subjectId,
                        'school_class_id' => $schoolClass['id'],
                        'academic_year_id' => $academicYearId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
                $subjectIndex++;
            }
        }
        DB::table('curriculums')->insert($curriculumRows);
        DB::table('teaching_assignments')->insert($assignmentRows);
        $assignmentIds = [];
        foreach (DB::table('teaching_assignments')
            ->where('academic_year_id', $academicYearId)
            ->get(['id', 'school_class_id', 'subject_id']) as $assignment) {
            $assignmentIds[$assignment->school_class_id][$assignment->subject_id] = $assignment->id;
        }

        $enrollmentRows = [];
        $registrationRows = [];
        $registrationData = [];
        $candidateNumber = 0;
        $studentNumber = 0;
        foreach ($courseData as $course) {
            for ($index = 0; $index < $course['enrollments']; $index++) {
                $candidateNumber++;
                $isEnrolled = $index < $course['students'];
                $identity = AngolanStudentIdentity::forSequence($candidateNumber);
                $enrollmentCode = Enrollment::generateEnrollmentCode($candidateNumber, $now);
                $dateOfBirth = sprintf('2008-%02d-%02d', ($candidateNumber % 12) + 1, ($candidateNumber % 28) + 1);
                $enrollmentRows[] = [
                    'enrollmentCode' => $enrollmentCode,
                    'fullName' => $identity['fullName'],
                    'dateOfBirth' => $dateOfBirth,
                    'phone' => $identity['phone'],
                    'email' => $identity['email'],
                    'gender' => $identity['gender'],
                    'idCard' => $identity['idCard'],
                    'course_id' => $courseIds[$course['code']],
                    'courseId2' => null,
                    'courseId3' => null,
                    'academic_year_id' => $academicYearId,
                    'status' => $isEnrolled ? 'aprovado' : 'pendente',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (! $isEnrolled) {
                    continue;
                }

                $studentNumber++;
                $schoolClass = $classIds[$courseIds[$course['code']]][($studentNumber - 1) % 2];
                $studentId = sprintf('AL-%03d26', $studentNumber);
                $registrationRows[] = [
                    'user_id' => $studentNumber === 1 ? $userIds['aluno@sgschool.com'] : null,
                    'fullName' => $identity['fullName'],
                    'studentId' => $studentId,
                    'courseId' => $courseIds[$course['code']],
                    'dateOfBirth' => $dateOfBirth,
                    'idCard' => $identity['idCard'],
                    'gender' => $identity['gender'],
                    'phone' => $identity['phone'],
                    'email' => $identity['email'],
                    'fatherName' => $identity['fatherName'],
                    'motherName' => $identity['motherName'],
                    'guardianPhone' => $identity['phone'],
                    'schoolClassId' => $schoolClass['id'],
                    'academic_year_id' => $academicYearId,
                    'period' => $schoolClass['period'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                $registrationData[] = [
                    'studentId' => $studentId,
                    'courseCode' => $course['code'],
                    'schoolClassId' => $schoolClass['id'],
                ];
            }
        }
        DB::table('enrollments')->insert($enrollmentRows);
        $enrollmentIds = DB::table('enrollments')->pluck('id', 'enrollmentCode');
        $paymentRows = [];
        foreach ($enrollmentRows as $enrollment) {
            $isPaid = $enrollment['status'] === 'aprovado';
            $paymentRows[] = [
                'enrollment_id' => $enrollmentIds[$enrollment['enrollmentCode']],
                'status' => $isPaid ? 'pago' : 'naoPago',
                'paidAt' => $isPaid ? $now : null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('payments')->insert($paymentRows);
        DB::table('registrations')->insert($registrationRows);
        $registrationIds = DB::table('registrations')->pluck('id', 'studentId');

        $scoreRows = [];
        $attendanceRows = [];
        foreach ($registrationData as $studentIndex => $student) {
            $registrationId = $registrationIds[$student['studentId']];
            $course = $courseDataByCode[$student['courseCode']];

            foreach ($course['subjects'] as $index => $name) {
                $subjectId = $subjectIds[$subjectCodesByName[$name]];
                $assignmentId = $assignmentIds[$student['schoolClassId']][$subjectId];

                foreach ([1, 2, 3] as $trimester) {
                    $scoreRows[] = [
                        'registration_id' => $registrationId,
                        'teaching_assignment_id' => $assignmentId,
                        'trimester' => $trimester,
                        'p1' => ($studentIndex + $index + $trimester) % 11 === 0 ? null : 10 + (($studentIndex + $index + $trimester) % 10),
                        'p2' => ($studentIndex + $index + $trimester) % 13 === 0 ? null : 11 + (($studentIndex + $index + $trimester) % 10),
                        'mac' => 12 + (($studentIndex + $index + $trimester) % 8),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                if ($index === $studentIndex % 3 && $studentIndex % 3 !== 0) {
                    $attendanceRows[] = [
                        'registration_id' => $registrationId,
                        'teaching_assignment_id' => $assignmentId,
                        'date' => sprintf('2026-10-%02d', ($studentIndex % 28) + 1),
                        'justified' => $studentIndex % 2 === 0,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }
        }

        foreach (array_chunk($scoreRows, 100) as $scoreBatch) {
            DB::table('scores')->insert($scoreBatch);
        }
        DB::table('attendances')->insert($attendanceRows);
    }
}
