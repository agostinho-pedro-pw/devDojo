<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_classes', function (Blueprint $table) {
            $table->foreignId('academic_year_id')
                ->nullable()
                ->after('class_level_id')
                ->constrained('academic_years')
                ->nullOnDelete();
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->foreignId('academic_year_id')
                ->nullable()
                ->after('schoolClassId')
                ->constrained('academic_years')
                ->nullOnDelete();
        });

        $targetYear = DB::table('academic_years')
            ->where('designation', '2026/2027')
            ->first();

        if (! $targetYear) {
            $targetYearId = DB::table('academic_years')->insertGetId([
                'designation' => '2026/2027',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $targetYearId = $targetYear->id;
        }

        // Liga turmas existentes ao ano indicado pelas suas atribuições.
        foreach (DB::table('school_classes')->get(['id', 'academic_year_id']) as $schoolClass) {
            $yearId = DB::table('teaching_assignments')
                ->where('school_class_id', $schoolClass->id)
                ->value('academic_year_id');

            DB::table('school_classes')
                ->where('id', $schoolClass->id)
                ->update(['academic_year_id' => $yearId ?: $targetYearId]);
        }

        // Recupera o ano das candidaturas ou resultados já associados às matrículas.
        foreach (DB::table('registrations')->get(['id', 'idCard', 'email', 'schoolClassId', 'academic_year_id']) as $registration) {
            $yearId = null;

            if ($registration->idCard) {
                $yearId = DB::table('enrollments')
                    ->where('idCard', $registration->idCard)
                    ->value('academic_year_id');
            }

            if (! $yearId && $registration->email) {
                $yearId = DB::table('enrollments')
                    ->where('email', $registration->email)
                    ->value('academic_year_id');
            }

            if (! $yearId) {
                $yearId = DB::table('year_results')
                    ->where('registration_id', $registration->id)
                    ->value('academic_year_id');
            }

            if (! $yearId && $registration->schoolClassId) {
                $yearId = DB::table('school_classes')
                    ->where('id', $registration->schoolClassId)
                    ->value('academic_year_id');
            }

            DB::table('registrations')
                ->where('id', $registration->id)
                ->update(['academic_year_id' => $yearId ?: $targetYearId]);
        }

        // Move todos os dados ligados aos anos antigos para 2026/2027.
        foreach ([
            'enrollments',
            'school_classes',
            'registrations',
            'teaching_assignments',
            'year_results',
        ] as $table) {
            DB::table($table)->update(['academic_year_id' => $targetYearId]);
        }

        // Elimina atribuições repetidas depois da normalização do ano.
        $assignmentIds = DB::table('teaching_assignments')
            ->select('subject_id', 'school_class_id', 'academic_year_id')
            ->groupBy('subject_id', 'school_class_id', 'academic_year_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($assignmentIds as $duplicate) {
            $ids = DB::table('teaching_assignments')
                ->where('subject_id', $duplicate->subject_id)
                ->where('school_class_id', $duplicate->school_class_id)
                ->where('academic_year_id', $duplicate->academic_year_id)
                ->orderBy('id')
                ->pluck('id');
            $keepId = $ids->shift();

            foreach ($ids as $duplicateId) {
                foreach (DB::table('scores')->where('teaching_assignment_id', $duplicateId)->get() as $score) {
                    $keptScore = DB::table('scores')
                        ->where('teaching_assignment_id', $keepId)
                        ->where('registration_id', $score->registration_id)
                        ->where('trimester', $score->trimester)
                        ->exists();

                    if ($keptScore) {
                        DB::table('scores')->where('id', $score->id)->delete();
                    } else {
                        DB::table('scores')
                            ->where('id', $score->id)
                            ->update(['teaching_assignment_id' => $keepId]);
                    }
                }
                DB::table('attendances')
                    ->where('teaching_assignment_id', $duplicateId)
                    ->update(['teaching_assignment_id' => $keepId]);
                DB::table('teaching_assignments')->where('id', $duplicateId)->delete();
            }
        }

        // Mantém um único resultado anual por matrícula.
        $yearResultDuplicates = DB::table('year_results')
            ->select('registration_id', 'academic_year_id')
            ->groupBy('registration_id', 'academic_year_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($yearResultDuplicates as $duplicate) {
            $ids = DB::table('year_results')
                ->where('registration_id', $duplicate->registration_id)
                ->where('academic_year_id', $duplicate->academic_year_id)
                ->orderBy('id')
                ->pluck('id');
            $keepId = $ids->shift();

            foreach ($ids as $duplicateId) {
                DB::table('year_results')->where('id', $duplicateId)->delete();
            }
        }

        // Remove anos antigos apenas depois de migrar todos os dados ligados.
        DB::table('academic_years')
            ->where('id', '<>', $targetYearId)
            ->delete();

        Schema::table('academic_years', function (Blueprint $table) {
            $table->unique('designation');
        });
    }

    public function down(): void
    {
        Schema::table('academic_years', function (Blueprint $table) {
            $table->dropUnique(['designation']);
        });

        Schema::table('school_classes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('academic_year_id');
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('academic_year_id');
        });
    }
};
