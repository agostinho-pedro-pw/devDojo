<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('year_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')
                ->constrained('registrations')
                ->cascadeOnDelete();
            $table->foreignId('academic_year_id')
                ->constrained('academic_years')
                ->restrictOnDelete();
            $table->foreignId('school_class_id')
                ->constrained('school_classes')
                ->restrictOnDelete();
            $table->string('result', 20);
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();

            $table->unique(
                ['registration_id', 'academic_year_id'],
                'year_results_registration_year_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('year_results');
    }
};
