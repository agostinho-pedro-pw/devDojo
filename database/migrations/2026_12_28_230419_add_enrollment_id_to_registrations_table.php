<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Executa a migração. */
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->foreignId('enrollment_id')
                ->nullable()
                ->constrained('enrollments')
                ->nullOnDelete();
        });

        DB::table('registrations')
            ->whereNotNull('idCard')
            ->where('idCard', '<>', '')
            ->orderBy('id')
            ->chunkById(100, function (Collection $registrations): void {
                foreach ($registrations as $registration) {
                    $enrollmentId = DB::table('enrollments')
                        ->where('idCard', $registration->idCard)
                        ->orderBy('id')
                        ->value('id');

                    if ($enrollmentId !== null) {
                        DB::table('registrations')
                            ->where('id', $registration->id)
                            ->update(['enrollment_id' => $enrollmentId]);
                    }
                }
            });

        DB::table('enrollments')
            ->where('status', 'aceite')
            ->update(['status' => 'aprovado']);
        DB::table('enrollments')
            ->where('status', 'pedente')
            ->update(['status' => 'pendente']);
    }

    /** Reverte a migração. */
    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('enrollment_id');
        });
    }
};
