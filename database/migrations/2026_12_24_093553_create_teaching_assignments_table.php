<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Cria as atribuições de professores às turmas e anos letivos.
    public function up(): void
    {
        Schema::create('teaching_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('professor_id')->constrained('professors')->restrictOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->restrictOnDelete();
            $table->foreignId('school_class_id')->constrained('school_classes')->restrictOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->restrictOnDelete();
            $table->timestamps();

            $table->unique(
                ['subject_id', 'school_class_id', 'academic_year_id'],
                'teaching_assignment_subject_class_year_unique'
            );
        });
    }

    // Remove a tabela das atribuições.
    public function down(): void
    {
        Schema::dropIfExists('teaching_assignments');
    }
};
