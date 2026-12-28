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
        Schema::create('scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')
                ->constrained('registrations')
                ->cascadeOnDelete();
            $table->foreignId('teaching_assignment_id')
                ->constrained('teaching_assignments')
                ->restrictOnDelete();
            $table->unsignedTinyInteger('trimester');
            $table->decimal('mac', 5, 2)->nullable();
            $table->decimal('npt', 5, 2)->nullable();
            $table->decimal('p1', 5, 2)->nullable();
            $table->decimal('p2', 5, 2)->nullable();
            $table->timestamps();

            $table->unique(
                ['teaching_assignment_id', 'trimester', 'registration_id'],
                'scores_registration_assignment_trimester_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scores');
    }
};
