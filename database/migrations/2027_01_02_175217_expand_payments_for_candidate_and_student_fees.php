<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            $this->rebuildSqlitePayments(true);

            return;
        }

        Schema::table('payments', function (Blueprint $table): void {
            $table->dropForeign('payments_enrollment_id_foreign');
            $table->dropUnique('payments_enrollment_id_unique');
            $table->unsignedBigInteger('enrollment_id')->nullable()->change();
            $table->foreign('enrollment_id')
                ->references('id')
                ->on('enrollments')
                ->restrictOnDelete();

            $table->foreignId('registration_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();
            $table->foreignId('academic_year_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();
            $table->string('type')->nullable();
            $table->decimal('amount', 12, 2)->nullable();
            $table->string('method')->nullable();
            $table->unsignedTinyInteger('payment_month')->nullable();

            $table->unique(['enrollment_id', 'type'], 'payments_enrollment_type_unique');
            $table->unique(
                ['registration_id', 'type', 'academic_year_id', 'payment_month'],
                'payments_registration_type_year_month_unique'
            );
        });
    }

    public function down(): void
    {
        $hasNewPaymentData = DB::table('payments')
            ->whereNotNull('registration_id')
            ->orWhereNull('enrollment_id')
            ->orWhereNotNull('academic_year_id')
            ->orWhereNotNull('type')
            ->orWhereNotNull('amount')
            ->orWhereNotNull('method')
            ->orWhereNotNull('payment_month')
            ->exists();

        $hasDuplicateEnrollmentPayments = DB::table('payments')
            ->select('enrollment_id')
            ->whereNotNull('enrollment_id')
            ->groupBy('enrollment_id')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($hasNewPaymentData || $hasDuplicateEnrollmentPayments) {
            throw new RuntimeException(
                'Não é possível reverter: existem pagamentos que não cabem no esquema anterior.'
            );
        }

        if (DB::connection()->getDriverName() === 'sqlite') {
            $this->rebuildSqlitePayments(false);

            return;
        }

        Schema::table('payments', function (Blueprint $table): void {
            $table->dropForeign('payments_registration_id_foreign');
            $table->dropForeign('payments_academic_year_id_foreign');
            $table->dropForeign('payments_enrollment_id_foreign');
            $table->dropUnique('payments_enrollment_type_unique');
            $table->dropUnique('payments_registration_type_year_month_unique');
            $table->dropColumn([
                'registration_id',
                'academic_year_id',
                'type',
                'amount',
                'method',
                'payment_month',
            ]);
            $table->unsignedBigInteger('enrollment_id')->nullable(false)->change();
            $table->foreign('enrollment_id')
                ->references('id')
                ->on('enrollments')
                ->cascadeOnDelete();
            $table->unique('enrollment_id', 'payments_enrollment_id_unique');
        });
    }

    private function rebuildSqlitePayments(bool $expanded): void
    {
        $replacementTable = $expanded ? 'payments_new' : 'payments_legacy';

        Schema::create($replacementTable, function (Blueprint $table) use ($expanded, $replacementTable): void {
            $table->id();

            if ($expanded) {
                $table->foreignId('enrollment_id')
                    ->nullable()
                    ->constrained('enrollments')
                    ->restrictOnDelete();
                $table->foreignId('registration_id')
                    ->nullable()
                    ->constrained()
                    ->restrictOnDelete();
                $table->foreignId('academic_year_id')
                    ->nullable()
                    ->constrained()
                    ->restrictOnDelete();
                $table->string('type')->nullable();
                $table->decimal('amount', 12, 2)->nullable();
                $table->string('method')->nullable();
                $table->unsignedTinyInteger('payment_month')->nullable();
                $table->string('status')->default('naoPago');
                $table->timestamp('paidAt')->nullable();
                $table->timestamps();
                $table->unique(
                    ['enrollment_id', 'type'],
                    $replacementTable.'_enrollment_type_unique'
                );
                $table->unique(
                    ['registration_id', 'type', 'academic_year_id', 'payment_month'],
                    $replacementTable.'_registration_type_year_month_unique'
                );

                return;
            }

            $table->foreignId('enrollment_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('status')->default('naoPago');
            $table->timestamp('paidAt')->nullable();
            $table->timestamps();
            $table->unique('enrollment_id', $replacementTable.'_enrollment_id_unique');
        });

        DB::table('payments')
            ->select(['id', 'enrollment_id', 'status', 'paidAt', 'created_at', 'updated_at'])
            ->orderBy('id')
            ->chunkById(500, function ($payments) use ($replacementTable): void {
                DB::table($replacementTable)->insert(
                    $payments->map(fn (object $payment): array => (array) $payment)->all()
                );
            });

        Schema::drop('payments');
        Schema::rename($replacementTable, 'payments');
    }
};
