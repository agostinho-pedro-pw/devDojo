<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('fullName')->nullable();
            $table->string('studentId', 8);
            $table->unique('studentId', 'registrations_student_id_unique');

            $table->foreignId('courseId')
                ->nullable()
                ->constrained('courses')
                ->nullOnDelete();

            $table->date('dateOfBirth')->nullable();
            $table->string('gender', 20)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();

            $table->foreignId('schoolClassId')
                ->nullable()
                ->constrained('school_classes')
                ->nullOnDelete();

            $table->foreignId('academicYearId')
                ->nullable()
                ->constrained('academic_years')
                ->nullOnDelete();

            $table->foreignId('roomId')
                ->nullable()
                ->constrained('rooms', 'room_id')
                ->nullOnDelete();

            $table->string('period', 20)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
