<?php

namespace App\Services;

use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\SchoolClass;
use Illuminate\Support\Str;

class SchoolClassNameGenerator
{
    public function generate(
        Course $course,
        ClassLevel $classLevel,
        int $academicYearId,
        string $period,
        ?SchoolClass $excluding = null
    ): string {
        $classes = SchoolClass::query()
            ->where('course_id', $course->id)
            ->where('class_level_id', $classLevel->classLevelId)
            ->where('academic_year_id', $academicYearId)
            ->when($excluding, fn ($query) => $query->where('id', '<>', $excluding->id))
            ->pluck('className');

        $usedLetters = [];
        foreach ($classes as $className) {
            if (preg_match('/\s([A-Z]+)\s[MTN]$/', (string) $className, $matches) === 1) {
                $usedLetters[$matches[1]] = true;
            }
        }

        $grade = Str::beforeLast($classLevel->classLevelName, ' Classe');
        $turn = ['manha' => 'M', 'tarde' => 'T', 'noite' => 'N'][$period];

        for ($index = 0; ; $index++) {
            $letter = $this->letterFor($index);

            if (! isset($usedLetters[$letter])) {
                return sprintf('%s %s %s %s', $course->courseCode, $grade, $letter, $turn);
            }
        }
    }

    private function letterFor(int $index): string
    {
        $letter = '';

        do {
            $letter = chr(($index % 26) + 65).$letter;
            $index = intdiv($index, 26) - 1;
        } while ($index >= 0);

        return $letter;
    }
}
