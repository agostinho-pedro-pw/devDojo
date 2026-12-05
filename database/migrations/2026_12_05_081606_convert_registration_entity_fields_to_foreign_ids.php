<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->convertLegacyRegistrationValues();

        Schema::table('registrations', function (Blueprint $table) {
            $table->renameColumn('department', 'departmentId');
            $table->renameColumn('course', 'courseId');
            $table->renameColumn('schoolClass', 'schoolClassId');
            $table->renameColumn('academicYear', 'academicYearId');
            $table->renameColumn('room', 'roomId');
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->unsignedBigInteger('departmentId')->nullable()->change();
            $table->unsignedBigInteger('courseId')->nullable()->change();
            $table->unsignedBigInteger('schoolClassId')->nullable()->change();
            $table->unsignedBigInteger('academicYearId')->nullable()->change();
            $table->unsignedBigInteger('roomId')->nullable()->change();
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->foreign('departmentId')
                ->references('department_id')
                ->on('departments')
                ->nullOnDelete();
            $table->foreign('courseId')
                ->references('id')
                ->on('courses')
                ->nullOnDelete();
            $table->foreign('schoolClassId')
                ->references('id')
                ->on('school_classes')
                ->nullOnDelete();
            $table->foreign('academicYearId')
                ->references('id')
                ->on('academic_years')
                ->nullOnDelete();
            $table->foreign('roomId')
                ->references('room_id')
                ->on('rooms')
                ->nullOnDelete();
        });
    }

    private function convertLegacyRegistrationValues(): void
    {
        $relations = [
            'department' => ['departments', 'department_id', ['department_name', 'department_code']],
            'course' => ['courses', 'id', ['courseName', 'courseCode']],
            'schoolClass' => ['school_classes', 'id', ['className']],
            'academicYear' => ['academic_years', 'id', ['designation']],
            'room' => ['rooms', 'room_id', ['designation']],
        ];

        foreach (DB::table('registrations')->get() as $registration) {
            $values = [];

            foreach ($relations as $column => [$table, $primaryKey, $labels]) {
                $legacyValue = $registration->{$column};

                if ($legacyValue === null) {
                    continue;
                }

                $legacyValue = trim((string) $legacyValue);

                if ($legacyValue === '') {
                    $values[$column] = null;

                    continue;
                }

                $relatedId = DB::table($table)
                    ->where($primaryKey, $legacyValue)
                    ->value($primaryKey);

                foreach ($labels as $label) {
                    if ($relatedId !== null) {
                        break;
                    }

                    $relatedId = DB::table($table)
                        ->where($label, $legacyValue)
                        ->value($primaryKey);
                }

                if ($relatedId === null) {
                    throw new RuntimeException(
                        "Unable to resolve registration {$registration->id} {$column} value: {$legacyValue}"
                    );
                }

                $values[$column] = $relatedId;
            }

            if ($values !== []) {
                DB::table('registrations')
                    ->where('id', $registration->id)
                    ->update($values);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropForeign(['departmentId']);
            $table->dropForeign(['courseId']);
            $table->dropForeign(['schoolClassId']);
            $table->dropForeign(['academicYearId']);
            $table->dropForeign(['roomId']);
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->string('departmentId')->nullable()->change();
            $table->string('courseId')->nullable()->change();
            $table->string('schoolClassId')->nullable()->change();
            $table->string('academicYearId', 20)->nullable()->change();
            $table->string('roomId', 30)->nullable()->change();
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->renameColumn('departmentId', 'department');
            $table->renameColumn('courseId', 'course');
            $table->renameColumn('schoolClassId', 'schoolClass');
            $table->renameColumn('academicYearId', 'academicYear');
            $table->renameColumn('roomId', 'room');
        });
    }
};
