<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class SubjectSeeder extends Seeder
{
    /**
     * Cria ou actualiza o catálogo de disciplinas sem alterar as relações existentes.
     */
    public function run(): void
    {
        foreach (Subject::CATALOG as $name => $code) {
            Subject::query()->updateOrCreate(
                ['name' => $name],
                ['code' => $code]
            );
        }

        $usedCodes = Subject::query()
            ->whereIn('name', array_keys(Subject::CATALOG))
            ->pluck('code')
            ->all();

        Subject::query()
            ->whereNotIn('name', array_keys(Subject::CATALOG))
            ->orderBy('id')
            ->get()
            ->each(function (Subject $subject) use (&$usedCodes): void {
                $code = $this->alphabeticCodeFor($subject->name, $usedCodes);

                if ($subject->code !== $code) {
                    $subject->update(['code' => $code]);
                }
            });
    }

    /**
     * @param  array<int, string>  $usedCodes
     */
    private function alphabeticCodeFor(string $name, array &$usedCodes): string
    {
        $letters = preg_replace('/[^A-Z]/', '', Str::upper(Str::ascii($name))) ?? '';

        if ($letters === '') {
            throw new RuntimeException("Não foi possível gerar uma sigla alfabética para a disciplina '{$name}'.");
        }

        for ($length = min(3, strlen($letters)); $length <= strlen($letters); $length++) {
            $code = substr($letters, 0, $length);

            if (! in_array($code, $usedCodes, true)) {
                $usedCodes[] = $code;

                return $code;
            }
        }

        for ($suffixLength = 1; ; $suffixLength++) {
            $suffix = str_repeat('A', $suffixLength);
            $code = substr($letters, 0, 50 - strlen($suffix)).$suffix;

            if (! in_array($code, $usedCodes, true)) {
                $usedCodes[] = $code;

                return $code;
            }
        }
    }
}
