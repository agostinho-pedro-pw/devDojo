<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Cria a tabela de disciplinas.
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('code', 50)->unique();
            $table->timestamps();
        });
    }

    // Remove a tabela de disciplinas.
    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
