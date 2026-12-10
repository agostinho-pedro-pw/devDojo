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
        DB::table('enrollments')
            ->where('status', 'pedente')
            ->update(['status' => 'pendente']);

        Schema::table('enrollments', function (Blueprint $table) {
            $table->string('status')->default('pendente')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->string('status')->default('pedente')->change();
        });

        DB::table('enrollments')
            ->where('status', 'pendente')
            ->update(['status' => 'pedente']);
    }
};
