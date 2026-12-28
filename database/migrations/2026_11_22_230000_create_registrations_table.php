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
            $table->foreignId('user_id')
                ->nullable()
                ->unique()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('fullName')->nullable();
            $table->string('studentId', 8);
            $table->unique('studentId', 'registrations_student_id_unique');
            $table->foreignId('courseId')
                ->nullable()
                ->constrained('courses')
                ->nullOnDelete();
            $table->date('dateOfBirth')->nullable();
            $table->string('idCard', 30)->nullable(); // número do BI
            $table->string('gender', 20)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->text('observation')->nullable();
            $table->string('photoPath')->nullable();
            $table->string('fatherName')->nullable();
            $table->string('motherName')->nullable();
            $table->string('guardianPhone')->nullable();
            $table->foreignId('schoolClassId')
                ->nullable()
                ->constrained('school_classes')
                ->nullOnDelete();
            $table->foreignId('academic_year_id')
                ->nullable()
                ->constrained('academic_years')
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
