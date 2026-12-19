<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class IndexController extends Controller
{
    // acessa a home page
    public function index()
    {
        return view('site.home.index');
    }

    // acessa a view consultar inscrições
    public function check(Request $request): View
    {
        $valor = trim((string) ($request->input('enrollmentCode')
            ?: $request->input('idCard')
            ?: $request->input('name', '')));
        $search = $valor;
        $valorBi = strtoupper($valor);
        $valor = '#'.ltrim($valor, '#');
        $enrollment = null;

        if ($search !== '') {
            $enrollment = Enrollment::query()
                ->with(['course', 'course2', 'course3'])
                // Mantém o OR agrupado para respeitar os filtros globais do model.
                ->where(function (Builder $query) use ($valor, $valorBi): void {
                    $query->where('enrollmentCode', $valor)
                        ->orWhere('idCard', $valorBi);
                })
                ->first();
        }

        return view('site.checkEnrollments.index', [
            'enrollment' => $enrollment,
            'searchValue' => $search,
            'searchError' => $search && ! $enrollment
                ? 'Nenhuma inscrição encontrada com esse número de candidatura ou de BI.'
                : null,
        ]);
    }

    public function enrollmentsWeb(): View
    {
        $academicYears = AcademicYear::orderBy('id')->get();
        $courses = Course::orderBy('courseName')->get();
        $activeAcademicYearId = $academicYears->last()?->id;

        return view('site.enrollmentsWeb.index', compact('academicYears', 'activeAcademicYearId', 'courses'));
    }

    public function storeEnrollment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        $data = $request->only([
            'fullName',
            'dateOfBirth',
            'phone',
            'email',
            'gender',
            'idCard',
            'course_id',
            'courseId2',
            'courseId3',
        ]);
        $data['courseId2'] = $request->input('courseId2') ?: null;
        $data['courseId3'] = $request->input('courseId3') ?: null;
        $data['academic_year_id'] = $validated['academic_year_id'];

        if ($request->hasFile('bi')) {
            $data['idPath'] = $request->file('bi')->store('enrollments/bi', 'local');
        }

        if ($request->hasFile('certificado')) {
            $data['certificatePath'] = $request->file('certificado')->store('enrollments/certificados', 'local');
        }

        $enrollment = Enrollment::create($data);
        $enrollment->enrollmentCode = sprintf(
            '#%03d%s',
            random_int(0, 999),
            now()->format('y')
        );
        $enrollment->load(['course', 'course2', 'course3']);
        $enrollment->save();

        $paymentData = [
            'candidate' => $enrollment->fullName,
            'courses' => [],
        ];

        foreach ([$enrollment->course, $enrollment->course2, $enrollment->course3] as $course) {
            if ($course) {
                $paymentData['courses'][] = [
                    'number' => count($paymentData['courses']) + 1,
                    'name' => $course->courseName,
                    'reference' => '1'.random_int(1000000000, 9999999999).random_int(100000000, 999999999),
                ];
            }
        }

        session()->put('enrollmentReceipts.'.$enrollment->enrollmentCode, $paymentData);

        return redirect()
            ->route('enrollmentsWeb.create')
            ->with('success', 'Inscrição submetida com sucesso.')
            ->with('enrollment_success', true)
            ->with('enrollmentCode', $enrollment->enrollmentCode)
            ->with('paymentData', $paymentData);
    }

    public function downloadEnrollmentReceipt(string $enrollmentCode): Response
    {
        $enrollment = Enrollment::query()
            ->where('enrollmentCode', '#'.$enrollmentCode)
            ->firstOrFail();
        $paymentData = session()->get('enrollmentReceipts.'.$enrollment->enrollmentCode);

        abort_unless(is_array($paymentData), 404);

        return Pdf::loadView('site.paymentReceipt.index', [
            'paymentData' => $paymentData,
            'enrollmentCode' => $enrollment->enrollmentCode,
        ])
            ->setPaper('A4', 'portrait')
            ->download('comprovativo-inscricao.pdf');
    }
}
