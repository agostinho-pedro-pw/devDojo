<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_classes', function (Blueprint $table): void {
            $table->string('className', 150)->nullable()->change();
        });

        $schoolClasses = DB::table('school_classes')
            ->join('courses', 'courses.id', '=', 'school_classes.course_id')
            ->leftJoin('class_levels', 'class_levels.classLevelId', '=', 'school_classes.class_level_id')
            ->select([
                'school_classes.id',
                'school_classes.course_id',
                'school_classes.class_level_id',
                'school_classes.academic_year_id',
                'school_classes.period',
                'courses.courseCode',
                'class_levels.classLevelName',
            ])
            ->orderBy('school_classes.id')
            ->get();

        foreach ($schoolClasses->groupBy(
            fn (object $schoolClass): string => implode(':', [
                $schoolClass->course_id,
                $schoolClass->class_level_id,
                $schoolClass->academic_year_id,
            ])
        ) as $group) {
            foreach ($group->values() as $index => $schoolClass) {
                if ($schoolClass->classLevelName === null || $schoolClass->academic_year_id === null) {
                    throw new RuntimeException(
                        "A turma {$schoolClass->id} não tem classe ou ano lectivo associado."
                    );
                }

                $turn = match (strtolower($schoolClass->period)) {
                    'manha', 'manhã' => 'M',
                    'tarde' => 'T',
                    'noite' => 'N',
                    default => throw new RuntimeException(
                        "A turma {$schoolClass->id} tem um período inválido."
                    ),
                };
                $grade = Str::beforeLast($schoolClass->classLevelName, ' Classe');

                DB::table('school_classes')
                    ->where('id', $schoolClass->id)
                    ->update([
                        'className' => sprintf(
                            '%s %s %s %s',
                            $schoolClass->courseCode,
                            $grade,
                            self::letterFor($index),
                            $turn
                        ),
                    ]);
            }
        }
    }

    public function down(): void
    {
        $schoolClasses = DB::table('school_classes')
            ->join('class_levels', 'class_levels.classLevelId', '=', 'school_classes.class_level_id')
            ->select([
                'school_classes.id',
                'school_classes.className',
                'class_levels.classLevelName',
            ])
            ->get();

        foreach ($schoolClasses as $schoolClass) {
            if (preg_match('/\s([A-Z]+)\s[MTN]$/', $schoolClass->className, $matches) !== 1) {
                continue;
            }

            $grade = Str::beforeLast($schoolClass->classLevelName, ' Classe');
            DB::table('school_classes')
                ->where('id', $schoolClass->id)
                ->update(['className' => $grade.' '.$matches[1]]);
        }
    }

    private static function letterFor(int $index): string
    {
        $letter = '';

        do {
            $letter = chr(($index % 26) + 65).$letter;
            $index = intdiv($index, 26) - 1;
        } while ($index >= 0);

        return $letter;
    }
};
