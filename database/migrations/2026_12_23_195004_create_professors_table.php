<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Cria a tabela de professores.
    public function up(): void
    {
        Schema::create('professors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->nullable()
                ->unique()
                ->constrained('users')
                ->nullOnDelete();
            // A disciplina tem de existir antes do professor.
            $table->foreignId('subject_id')
                ->constrained('subjects')
                ->restrictOnDelete();
            $table->string('fullName');
            $table->string('employeeNumber', 50)->nullable()->unique();
            $table->string('idCard', 50);
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('status')->default('active');
            $table->text('observation')->nullable();
            $table->string('photoPath')->nullable();
            $table->timestamps();
        });
    }

    // Remove a tabela de professores.
    public function down(): void
    {
        Schema::dropIfExists('professors');
    }
};
