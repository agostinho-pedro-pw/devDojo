<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->string('enrollmentCode', 20)->nullable()->unique();
            $table->string('fullName', 302)->nullable();
            $table->date('dateOfBirth')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('gender', 20);
            $table->string('idCard')->nullable();
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->foreignId('courseId2')->nullable()->constrained('courses')->nullOnDelete();
            $table->foreignId('courseId3')->nullable()->constrained('courses')->nullOnDelete();
            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();
            $table->string('status')->default('pendente');
            $table->string('idPath')->nullable();
            $table->string('certificatePath')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
