<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->transformCodes('/\ACAND-(\d+)-(\d{2})\z/', 'CAND-${1}${2}');
    }

    public function down(): void
    {
        $this->transformCodes('/\ACAND-(\d{3,})(\d{2})\z/', 'CAND-${1}-${2}');
    }

    private function transformCodes(string $pattern, string $replacement): void
    {
        DB::table('enrollments')
            ->where('enrollmentCode', 'like', 'CAND-%')
            ->chunkById(500, function (Collection $enrollments) use ($pattern, $replacement): void {
                foreach ($enrollments as $enrollment) {
                    $enrollmentCode = preg_replace($pattern, $replacement, $enrollment->enrollmentCode);

                    if ($enrollmentCode === null) {
                        throw new RuntimeException('Não foi possível converter o código da candidatura.');
                    }

                    if ($enrollmentCode !== $enrollment->enrollmentCode) {
                        DB::table('enrollments')
                            ->where('id', $enrollment->id)
                            ->update(['enrollmentCode' => $enrollmentCode]);
                    }
                }
            });
    }
};
