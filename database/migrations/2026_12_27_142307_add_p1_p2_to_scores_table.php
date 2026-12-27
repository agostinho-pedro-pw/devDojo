<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Adiciona as novas provas sem alterar os valores legados existentes. */
    public function up(): void
    {
        Schema::table('scores', function (Blueprint $table) {
            $table->decimal('p1', 5, 2)->nullable();
            $table->decimal('p2', 5, 2)->nullable();
            $table->decimal('mac', 5, 2)->nullable()->change();
            // A NPT antiga fica preservada, mas não será preenchida nos novos lançamentos.
            $table->decimal('npt', 5, 2)->nullable()->change();
        });
    }

    /** Remove apenas as colunas novas; a NPT permanece nullable para não perder dados. */
    public function down(): void
    {
        Schema::table('scores', function (Blueprint $table) {
            $table->dropColumn(['p1', 'p2']);
        });
    }
};
