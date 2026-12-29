<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Registration;
use App\Models\User;
use Database\Factories\AngolanStudentIdentity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class DemoStudentIdentitySeeder extends Seeder
{
    /**
     * Replace only the original demo placeholders, keeping their relations and history.
     */
    public function run(): void
    {
        $counts = DB::transaction(function (): array {
            $enrollments = Enrollment::withTrashed()
                ->where(function (Builder $query): void {
                    $query->where('email', 'aluno@sgschool.com')
                        ->orWhere('email', 'like', 'candidato.%@sgschool.test');
                    $query->orWhereBetween('enrollmentCode', ['CAND-00100', 'CAND-10099']);
                })
                ->get();

            $targets = [];
            foreach ($enrollments as $enrollment) {
                $sequence = $this->demoSequence($enrollment);

                if ($sequence !== null) {
                    $targets[$enrollment->id] = [
                        'enrollment' => $enrollment,
                        'sequence' => $sequence,
                        'identity' => AngolanStudentIdentity::forSequence($sequence),
                        'oldEmail' => $enrollment->email,
                    ];
                }
            }

            $targetIds = array_keys($targets);
            $oldEmails = array_column($targets, 'oldEmail');
            $newEmails = array_map(
                fn (array $target): string => $target['identity']['email'],
                $targets
            );

            if (count($newEmails) !== count(array_unique($newEmails))) {
                throw new RuntimeException('Foram gerados emails duplicados para os dados de demonstração.');
            }

            if ($targetIds !== []) {
                $conflictingEnrollments = Enrollment::withTrashed()
                    ->whereIn('email', $newEmails)
                    ->whereNotIn('id', $targetIds)
                    ->exists();

                if ($conflictingEnrollments) {
                    throw new RuntimeException('Um email gerado já pertence a outra candidatura.');
                }
            }

            $registrations = $targetIds === []
                ? collect()
                : Registration::withTrashed()
                    ->where(function (Builder $query) use ($oldEmails, $targetIds): void {
                        $query->whereIn('email', $oldEmails)
                            ->orWhereIn('enrollment_id', $targetIds);
                    })
                    ->get()
                    ->filter(function (Registration $registration) use ($targets): bool {
                        $target = $targets[$registration->enrollment_id] ?? null;

                        if ($target === null) {
                            $target = collect($targets)->first(
                                fn (array $candidate): bool => $candidate['oldEmail'] === $registration->email
                            );
                        }

                        return $target !== null
                            && $this->isDemoRegistration($registration, $target['sequence']);
                    })
                    ->values();

            $registrationIds = $registrations->pluck('id')->all();
            $conflictingRegistrations = $registrationIds === []
                ? false
                : Registration::withTrashed()
                    ->whereIn('email', $newEmails)
                    ->whereNotIn('id', $registrationIds)
                    ->exists();

            if ($conflictingRegistrations) {
                throw new RuntimeException('Um email gerado já pertence a outra matrícula.');
            }

            $enrollmentCount = 0;
            foreach ($targets as $target) {
                /** @var Enrollment $enrollment */
                $enrollment = $target['enrollment'];
                $identity = $target['identity'];
                $enrollment->fill([
                    'fullName' => $identity['fullName'],
                    'gender' => $identity['gender'],
                    'email' => $identity['email'],
                    'phone' => $identity['phone'],
                    'idCard' => $identity['idCard'],
                ]);

                if ($enrollment->isDirty()) {
                    $enrollment->save();
                    $enrollmentCount++;
                }
            }

            $registrationCount = 0;
            $linkedUserIds = [];
            foreach ($registrations as $registration) {
                $target = $targets[$registration->enrollment_id] ?? collect($targets)->first(
                    fn (array $candidate): bool => $candidate['oldEmail'] === $registration->email
                );
                $identity = $target['identity'];
                $registration->fill([
                    'fullName' => $identity['fullName'],
                    'gender' => $identity['gender'],
                    'email' => $identity['email'],
                    'phone' => $identity['phone'],
                    'idCard' => $identity['idCard'],
                    'fatherName' => $identity['fatherName'],
                    'motherName' => $identity['motherName'],
                    'guardianPhone' => $identity['phone'],
                ]);

                if ($registration->isDirty()) {
                    $registration->save();
                    $registrationCount++;
                }

                if ($registration->user_id !== null) {
                    $linkedUserIds[$registration->user_id] = $identity['fullName'];
                }
            }

            $userCount = 0;
            foreach (User::query()->whereIn('id', array_keys($linkedUserIds))->get() as $user) {
                if (in_array(mb_strtolower(trim($user->name)), ['luís afonso', 'luis afonso'], true)) {
                    continue;
                }

                $user->name = $linkedUserIds[$user->id];

                if ($user->isDirty('name')) {
                    $user->save();
                    $userCount++;
                }
            }

            return [
                'enrollments' => $enrollmentCount,
                'registrations' => $registrationCount,
                'users' => $userCount,
            ];
        });

        $this->command?->info(sprintf(
            'Registos actualizados: %d candidaturas, %d matrículas e %d contas.',
            $counts['enrollments'],
            $counts['registrations'],
            $counts['users']
        ));
    }

    private function demoSequence(Enrollment $enrollment): ?int
    {
        $sequence = null;

        if ($enrollment->email === 'aluno@sgschool.com' && $enrollment->fullName === 'Ana Manuel') {
            $sequence = 1;
        } elseif (
            preg_match('/^candidato\.(\d{3})@sgschool\.test$/', (string) $enrollment->email, $matches) === 1
            && $enrollment->fullName === sprintf('Aluno %03d', (int) $matches[1])
        ) {
            $sequence = (int) $matches[1];
        } elseif (
            preg_match('/^CAND-(\d{3})\d{2}$/', (string) $enrollment->enrollmentCode, $codeMatches) === 1
            && (int) $codeMatches[1] >= 1
            && (int) $codeMatches[1] <= 100
        ) {
            $candidateSequence = (int) $codeMatches[1];
            $identity = AngolanStudentIdentity::forSequence($candidateSequence);
            foreach ([20, 40, 60, 80, 100] as $candidateSequence) {
                $legacyName = $this->legacyRepeatedSurnameName($candidateSequence);

                if (
                    $enrollment->fullName === $legacyName
                    && $enrollment->email === Str::slug($legacyName, '.')
                        .sprintf('%03d@sgschool.test', $candidateSequence)
                ) {
                    $sequence = $candidateSequence;
                    break;
                }
            }

            if (
                $sequence === null
                && $enrollment->fullName === $identity['fullName']
                && $enrollment->email === $identity['email']
            ) {
                $sequence = (int) $codeMatches[1];
            }
        }

        if ($sequence === null || $sequence < 1 || $sequence > 100) {
            return null;
        }

        if (
            preg_match('/^CAND-(\d{3})\d{2}$/', (string) $enrollment->enrollmentCode, $codeMatches) !== 1
            || (int) $codeMatches[1] !== $sequence
        ) {
            return null;
        }

        return $sequence;
    }

    private function isDemoRegistration(Registration $registration, int $sequence): bool
    {
        if ($sequence === 1) {
            if (
                $registration->email === 'aluno@sgschool.com'
                && $registration->fullName === 'Ana Manuel'
            ) {
                return true;
            }
        }

        if ($sequence !== 1 && $registration->email === sprintf('candidato.%03d@sgschool.test', $sequence)
            && $registration->fullName === sprintf('Aluno %03d', $sequence)) {
            return true;
        }

        $identity = AngolanStudentIdentity::forSequence($sequence);

        if (
            $registration->email === $identity['email']
            && $registration->fullName === $identity['fullName']
        ) {
            return true;
        }

        $legacyName = $this->legacyRepeatedSurnameName($sequence);

        return $legacyName !== null
            && $registration->email === Str::slug($legacyName, '.').sprintf('%03d@sgschool.test', $sequence)
            && $registration->fullName === $legacyName;
    }

    private function legacyRepeatedSurnameName(int $sequence): ?string
    {
        return [
            20 => 'Conceição Afonso Afonso',
            40 => 'Conceição Manuel Manuel',
            60 => 'Conceição Domingos Domingos',
            80 => 'Conceição António António',
            100 => 'Conceição Joaquim Joaquim',
        ][$sequence] ?? null;
    }
}
