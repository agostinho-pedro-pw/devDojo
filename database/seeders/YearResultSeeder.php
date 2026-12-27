<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Registration;
use App\Models\YearResult;
use App\Services\YearResultCalculator;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Seeder;

class YearResultSeeder extends Seeder
{
    public function run(YearResultCalculator $calculator): void
    {
        $registration = Registration::query()
            ->where('email', 'aluno@sgschool.com')
            ->first()
            ?? Registration::query()->where('studentId', 'AL-00126')->firstOrFail();
        $academicYear = AcademicYear::query()->where('designation', '2026/2027')->firstOrFail();
        $schoolClass = $registration->schoolClass()->firstOrFail();
        $calculation = $calculator->calculateForClass(
            new EloquentCollection([$registration]),
            $academicYear->id,
            $schoolClass
        )->firstOrFail();

        YearResult::query()->firstOrCreate(
            [
                'registration_id' => $registration->id,
                'academic_year_id' => $academicYear->id,
            ],
            [
                'school_class_id' => $schoolClass->id,
                'result' => $calculation['result'],
                'confirmed_at' => now()->startOfDay(),
            ]
        );
    }
}
