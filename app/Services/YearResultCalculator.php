<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Registration;
use App\Models\SchoolClass;
use App\Models\Score;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\YearResult;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;

class YearResultCalculator
{
    /**
     * Calcula médias, faltas e resultado de todas as matrículas da turma.
     *
     * @param  EloquentCollection<int, Registration>  $registrations
     * @return Collection<int, array{
     *     registration: Registration,
     *     result: string,
     *     subjects: list<array{
     *         subject: Subject,
     *         trimester_averages: array<int, float>,
     *         final_average: float,
     *         total_absences: int,
     *         justified_absences: int,
     *         unexcused_absences: int
     *     }>
     * }>
     */
    public function calculateForClass(
        EloquentCollection $registrations,
        int $academicYearId,
        SchoolClass $schoolClass
    ): Collection {
        $registrationIds = $registrations->modelKeys();
        $assignments = TeachingAssignment::query()
            ->with('subject')
            ->where('academic_year_id', $academicYearId)
            ->where('school_class_id', $schoolClass->id)
            ->orderBy('subject_id')
            ->get();
        $assignmentIds = $assignments->modelKeys();
        $scoresByRegistration = Score::query()
            ->whereIn('registration_id', $registrationIds)
            ->whereIn('teaching_assignment_id', $assignmentIds)
            ->get()
            ->groupBy('registration_id');
        $attendancesByRegistration = Attendance::query()
            ->whereIn('registration_id', $registrationIds)
            ->whereIn('teaching_assignment_id', $assignmentIds)
            ->get()
            ->groupBy('registration_id');

        return $registrations->map(function (Registration $registration) use (
            $assignments,
            $scoresByRegistration,
            $attendancesByRegistration
        ): array {
            $subjects = [];
            $allSubjectsComplete = $assignments->isNotEmpty();
            $allSubjectsPassed = true;
            $scores = $scoresByRegistration->get($registration->id, collect());
            $attendances = $attendancesByRegistration->get($registration->id, collect());

            foreach ($assignments as $assignment) {
                $scoresByTrimester = $scores
                    ->where('teaching_assignment_id', $assignment->id)
                    ->keyBy('trimester');
                $trimesterAverages = [];

                foreach ([1, 2, 3] as $trimester) {
                    $score = $scoresByTrimester->get($trimester);
                    $trimesterAverages[$trimester] = $score?->trimesterAverage() ?? 0.0;
                }

                // A média usa zero para notas em falta, mas o resultado só fica completo com todas lançadas.
                $isComplete = collect([1, 2, 3])->every(function (int $trimester) use (
                    $scoresByTrimester
                ): bool {
                    $score = $scoresByTrimester->get($trimester);

                    return $score !== null
                        && $score->p1 !== null
                        && $score->p2 !== null
                        && $score->mac !== null;
                });
                $finalAverage = round(array_sum($trimesterAverages) / 3, 2);
                $subjectAttendances = $attendances
                    ->where('teaching_assignment_id', $assignment->id);
                $justifiedAbsences = $subjectAttendances
                    ->where('justified', true)
                    ->count();
                $totalAbsences = $subjectAttendances->count();
                $unexcusedAbsences = $totalAbsences - $justifiedAbsences;

                if (! $isComplete) {
                    $allSubjectsComplete = false;
                } elseif (
                    $finalAverage < 10
                    || $unexcusedAbsences > Attendance::ABSENCE_LIMIT
                ) {
                    $allSubjectsPassed = false;
                }

                $subjects[] = [
                    'subject' => $assignment->subject,
                    'trimester_averages' => $trimesterAverages,
                    'final_average' => $finalAverage,
                    'total_absences' => $totalAbsences,
                    'justified_absences' => $justifiedAbsences,
                    'unexcused_absences' => $unexcusedAbsences,
                ];
            }

            $result = match (true) {
                ! $allSubjectsComplete => YearResult::INCOMPLETE,
                $allSubjectsPassed => YearResult::APPROVED,
                default => YearResult::FAILED,
            };

            return [
                'registration' => $registration,
                'result' => $result,
                'subjects' => $subjects,
            ];
        });
    }
}
