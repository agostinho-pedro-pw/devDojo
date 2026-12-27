<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\Professor;
use App\Models\Registration;
use App\Models\SchoolClass;
use App\Models\Score;
use App\Models\TeachingAssignment;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(): View
    {
        // O registo mais recente define o ano lectivo actual, como no formulário de candidaturas.
        $currentAcademicYear = AcademicYear::query()->latest('id')->first();
        $totalEnrollments = 0;
        $totalRegistrations = 0;
        $totalCourses = 0;
        $totalSchoolClasses = 0;
        $totalProfessors = 0;
        $pendingEnrollmentCount = 0;
        $pendingPaymentCount = 0;
        $recentEnrollments = collect();
        $nearlyFullClasses = collect();
        $pendingEnrollments = collect();
        $pendingPayments = collect();
        $coursePerformanceData = ['labels' => [], 'values' => []];
        $studentProgressData = [
            'labels' => ['I', 'II', 'III'],
            'values' => [null, null, null],
            'hasData' => false,
        ];
        $enrollmentsByCourseData = ['labels' => [], 'values' => []];
        $registrationsByClassData = ['labels' => [], 'values' => []];
        $registrationsByGender = collect();

        if ($currentAcademicYear !== null) {
            $academicYearId = $currentAcademicYear->id;
            $currentSchoolClassIds = TeachingAssignment::query()
                ->where('academic_year_id', $academicYearId)
                ->select('school_class_id');

            $totalEnrollments = Enrollment::query()
                ->where('academic_year_id', $academicYearId)
                ->count();
            $totalRegistrations = Registration::query()
                ->whereIn('schoolClassId', $currentSchoolClassIds)
                ->count();
            $totalCourses = Course::query()
                ->whereIn(
                    'id',
                    SchoolClass::query()
                        ->whereIn('id', $currentSchoolClassIds)
                        ->select('course_id')
                )
                ->count();
            $totalSchoolClasses = SchoolClass::query()
                ->whereIn('id', $currentSchoolClassIds)
                ->count();
            $totalProfessors = Professor::query()
                ->whereIn(
                    'id',
                    TeachingAssignment::query()
                        ->where('academic_year_id', $academicYearId)
                        ->select('professor_id')
                )
                ->count();

            $recentEnrollments = Enrollment::query()
                ->with('course')
                ->where('academic_year_id', $academicYearId)
                ->latest('id')
                ->take(5)
                ->get()
                ->map(fn (Enrollment $enrollment): array => $this->enrollmentSummary($enrollment));

            $pendingEnrollmentQuery = Enrollment::query()
                ->where('academic_year_id', $academicYearId)
                ->whereIn('status', Enrollment::PENDING_STATUSES);
            $pendingEnrollmentCount = (clone $pendingEnrollmentQuery)->count();
            $pendingEnrollments = $pendingEnrollmentQuery
                ->with('course')
                ->latest('id')
                ->take(5)
                ->get()
                ->map(fn (Enrollment $enrollment): array => $this->enrollmentSummary($enrollment));

            $pendingPaymentQuery = Payment::query()
                ->where('status', '!=', 'pago')
                ->whereHas('enrollment', fn (Builder $query) => $query->where('academic_year_id', $academicYearId));
            $pendingPaymentCount = (clone $pendingPaymentQuery)->count();
            $pendingPayments = $pendingPaymentQuery
                ->with('enrollment.course')
                ->latest('id')
                ->take(5)
                ->get()
                ->map(fn (Payment $payment): array => [
                    'name' => $payment->enrollment->fullName ?: '—',
                    'code' => $payment->enrollment->enrollmentCode ?: '—',
                    'course' => $payment->enrollment->course?->courseName ?? '—',
                    'status' => $this->paymentStatus($payment->status),
                ]);

            $nearlyFullClasses = SchoolClass::query()
                ->with([
                    'course:id,courseName',
                    'room:room_id,designation,capacity',
                ])
                ->withCount('registrations')
                ->whereIn('id', $currentSchoolClassIds)
                ->whereHas('room', fn (Builder $query) => $query->whereNotNull('capacity')->where('capacity', '>', 0))
                ->orderBy('className')
                ->get()
                ->filter(fn (SchoolClass $schoolClass): bool => $schoolClass->registrations_count * 100
                    >= $schoolClass->room->capacity * 80)
                ->map(fn (SchoolClass $schoolClass): array => [
                    'name' => $schoolClass->className ?: '—',
                    'course' => $schoolClass->course?->courseName ?? '—',
                    'room' => $schoolClass->room->designation,
                    'registrations' => $schoolClass->registrations_count,
                    'capacity' => $schoolClass->room->capacity,
                    'occupancyPercentage' => min(
                        100,
                        (int) round($schoolClass->registrations_count / $schoolClass->room->capacity * 100)
                    ),
                ])
                ->values();

            // Usa as notas legadas enquanto P1 e P2 ainda não existirem na base de dados.
            $scoreAverage = Schema::hasColumns('scores', ['p1', 'p2'])
                ? '(COALESCE(scores.p1, 0) + COALESCE(scores.p2, 0) + COALESCE(scores.mac, 0)) / 3'
                : '(COALESCE(scores.mac, 0) + COALESCE(scores.npt, 0)) / 2';
            $coursePerformance = Score::query()
                ->join('teaching_assignments', 'teaching_assignments.id', '=', 'scores.teaching_assignment_id')
                ->join('school_classes', 'school_classes.id', '=', 'teaching_assignments.school_class_id')
                ->join('courses', 'courses.id', '=', 'school_classes.course_id')
                ->where('teaching_assignments.academic_year_id', $academicYearId)
                ->selectRaw("courses.courseName as label, AVG({$scoreAverage}) as average")
                ->groupBy('courses.id', 'courses.courseName')
                ->orderBy('courses.courseName')
                ->get();
            $coursePerformanceData = [
                'labels' => $coursePerformance->pluck('label')->all(),
                'values' => $coursePerformance->pluck('average')
                    ->map(fn (string|float $average): float => round((float) $average, 2))
                    ->all(),
            ];

            $studentProgress = Score::query()
                ->whereHas(
                    'teachingAssignment',
                    fn (Builder $query) => $query->where('academic_year_id', $academicYearId)
                )
                ->whereIn('trimester', [1, 2, 3])
                ->select('trimester')
                ->selectRaw("AVG({$scoreAverage}) as average")
                ->groupBy('trimester')
                ->get()
                ->keyBy('trimester');
            $studentProgressData = [
                'labels' => ['I', 'II', 'III'],
                'values' => collect([1, 2, 3])
                    ->map(fn (int $trimester): ?float => $studentProgress->has($trimester)
                        ? round((float) $studentProgress->get($trimester)->average, 2)
                        : null)
                    ->all(),
                'hasData' => $studentProgress->isNotEmpty(),
            ];

            $courseChoices = Enrollment::query()
                ->where('academic_year_id', $academicYearId)
                ->whereNotNull('course_id')
                ->select('id as enrollment_id', 'course_id')
                ->union(
                    Enrollment::query()
                        ->where('academic_year_id', $academicYearId)
                        ->whereNotNull('courseId2')
                        ->select('id as enrollment_id', 'courseId2 as course_id')
                )
                ->union(
                    Enrollment::query()
                        ->where('academic_year_id', $academicYearId)
                        ->whereNotNull('courseId3')
                        ->select('id as enrollment_id', 'courseId3 as course_id')
                );
            $enrollmentsByCourse = DB::query()
                ->fromSub($courseChoices, 'course_choices')
                ->join('courses', 'courses.id', '=', 'course_choices.course_id')
                ->select('courses.courseName as label')
                ->selectRaw('COUNT(DISTINCT course_choices.enrollment_id) as total')
                ->groupBy('courses.id', 'courses.courseName')
                ->orderBy('courses.courseName')
                ->get();
            $enrollmentsByCourseData = [
                'labels' => $enrollmentsByCourse->pluck('label')->all(),
                'values' => $enrollmentsByCourse->pluck('total')->map(fn (int|string $total): int => (int) $total)->all(),
            ];

            $registrationsByClass = SchoolClass::query()
                ->with('course:id,courseName')
                ->withCount('registrations')
                ->whereIn('id', $currentSchoolClassIds)
                ->orderBy('className')
                ->get();
            $registrationsByClassData = [
                'labels' => $registrationsByClass
                    ->map(fn (SchoolClass $schoolClass): string => $schoolClass->className
                        .' · '.($schoolClass->course?->courseName ?? '—'))
                    ->all(),
                'values' => $registrationsByClass
                    ->pluck('registrations_count')
                    ->map(fn (int|string $total): int => (int) $total)
                    ->all(),
            ];

            $registrationsByGender = Registration::query()
                ->whereIn('schoolClassId', $currentSchoolClassIds)
                ->select('gender')
                ->selectRaw('COUNT(*) as total')
                ->groupBy('gender')
                ->get()
                ->groupBy(fn ($registration): string => filled($registration->gender)
                    ? $registration->gender
                    : 'Não indicado')
                ->map(fn ($registrations): int => (int) $registrations->sum('total'))
                ->map(fn (int $total, string $gender): array => [
                    'gender' => $gender,
                    'total' => $total,
                ])
                ->values();
        }

        return view('admin.dashboard.index.index', compact(
            'currentAcademicYear',
            'totalEnrollments',
            'totalRegistrations',
            'totalCourses',
            'totalSchoolClasses',
            'totalProfessors',
            'pendingEnrollmentCount',
            'pendingPaymentCount',
            'recentEnrollments',
            'nearlyFullClasses',
            'pendingEnrollments',
            'pendingPayments',
            'coursePerformanceData',
            'studentProgressData',
            'enrollmentsByCourseData',
            'registrationsByClassData',
            'registrationsByGender'
        ));
    }

    /**
     * @return array{
     *     name: string,
     *     code: string,
     *     course: string,
     *     status: string,
     *     statusClass: string,
     *     createdAt: string
     * }
     */
    private function enrollmentSummary(Enrollment $enrollment): array
    {
        $status = $this->enrollmentStatus($enrollment->status);

        return [
            'name' => $enrollment->fullName ?: '—',
            'code' => $enrollment->enrollmentCode ?: '—',
            'course' => $enrollment->course?->courseName ?? '—',
            'status' => $status['label'],
            'statusClass' => $status['class'],
            'createdAt' => $enrollment->created_at?->format('d/m/Y') ?? '—',
        ];
    }

    /**
     * @return array{label: string, class: string}
     */
    private function enrollmentStatus(string $status): array
    {
        return match (strtolower($status)) {
            'pendente', 'pedente' => ['label' => 'Pendente', 'class' => 'warning'],
            Enrollment::APPROVED_STATUS => ['label' => 'Aprovada', 'class' => 'success'],
            Enrollment::ACCEPTED_STATUS => ['label' => 'Matriculada', 'class' => 'primary'],
            default => ['label' => ucfirst($status), 'class' => 'secondary'],
        };
    }

    /**
     * @return array{label: string, class: string}
     */
    private function paymentStatus(string $status): array
    {
        return match (strtolower($status)) {
            'naopago', 'pendente' => ['label' => 'Pendente', 'class' => 'warning'],
            'pago' => ['label' => 'Pago', 'class' => 'success'],
            default => ['label' => ucfirst($status), 'class' => 'secondary'],
        };
    }
}
