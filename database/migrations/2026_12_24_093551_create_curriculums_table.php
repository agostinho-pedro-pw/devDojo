<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Cria os registos do plano curricular.
    public function up(): void
    {
        Schema::create('curriculums', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->restrictOnDelete();
            $table->foreignId('class_level_id')
                ->constrained('class_levels', 'classLevelId')
                ->restrictOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->restrictOnDelete();
            $table->timestamps();

            $table->unique(
                ['course_id', 'class_level_id', 'subject_id'],
                'curriculum_course_class_subject_unique'
            );
        });
    }

    // Remove a tabela do plano curricular.
    public function down(): void
    {
        Schema::dropIfExists('curriculums');
    }
};
