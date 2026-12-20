<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    // Acessa a página inicial
    public function index()
    {
        return view('site.home.index');
    }

    // Consulta inscrições
    public function check(Request $request)
    {
        $search = trim(
            $request->input('enrollmentCode')
                ?: $request->input('idCard')
                ?: $request->input('name', '')
        );

        $enrollment = null;

        if ($search) {
            $enrollment = Enrollment::with(['course', 'course2', 'course3'])
                ->where(function ($query) use ($search) {
                    $query->where('enrollmentCode', '#' . ltrim($search, '#'))
                        ->orWhere('idCard', strtoupper($search));
                })
                ->first();
        }

        return view('site.checkEnrollments.index', [
            'enrollment' => $enrollment,
            'searchValue' => $search,
            'searchError' => $search && !$enrollment
                ? 'Nenhuma inscrição encontrada com esse número de candidatura ou de BI.'
                : null,
        ]);
    }

    // Acessa o formulário de inscrição
    public function enrollmentsWeb()
    {
        $academicYears = AcademicYear::orderBy('id')->get();
        $courses = Course::orderBy('courseName')->get();

        $activeAcademicYearId = $academicYears->last()?->id;

        return view('site.enrollmentsWeb.index', compact(
            'academicYears',
            'activeAcademicYearId',
            'courses'
        ));
    }

    // Regista uma nova inscrição
    public function storeEnrollment(Request $request)
    {
        $request->validate([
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

        $data['academic_year_id'] = $request->academic_year_id;
        $data['courseId2'] = $request->courseId2 ?: null;
        $data['courseId3'] = $request->courseId3 ?: null;

        if ($request->hasFile('bi')) {
            $data['idPath'] = $request->file('bi')->store('enrollments/bi', 'local');
        }

        if ($request->hasFile('certificado')) {
            $data['certificatePath'] = $request->file('certificado')->store('enrollments/certificados', 'local');
        }

        $enrollment = Enrollment::create($data);

        $enrollment->enrollmentCode = '#' . random_int(100, 999) . now()->format('y');

        $enrollment->load(['course', 'course2', 'course3']);
        $enrollment->save();

        // Prepara os dados do comprovativo
        $paymentData = [
            'candidate' => $enrollment->fullName,
            'courses' => [],
        ];

        foreach ([$enrollment->course, $enrollment->course2, $enrollment->course3] as $course) {
            if ($course) {
                $paymentData['courses'][] = [
                    'number' => count($paymentData['courses']) + 1,
                    'name' => $course->courseName,
                    'reference' => '1' . random_int(1000000000, 9999999999) . random_int(100000000, 999999999),
                ];
            }
        }

        session()->put('enrollmentReceipts.' . $enrollment->enrollmentCode, $paymentData);

        return redirect()
            ->route('enrollmentsWeb.create')
            ->with('success', 'Inscrição submetida com sucesso.')
            ->with('enrollment_success', true)
            ->with('enrollmentCode', $enrollment->enrollmentCode)
            ->with('paymentData', $paymentData);
    }

    // Descarrega o comprovativo da inscrição
    public function downloadEnrollmentReceipt(string $enrollmentCode)
    {
        $enrollment = Enrollment::where('enrollmentCode', '#' . $enrollmentCode)->firstOrFail();

        $paymentData = session('enrollmentReceipts.' . $enrollment->enrollmentCode);

        abort_unless($paymentData, 404);

        return Pdf::loadView('site.paymentReceipt.index', [
            'paymentData' => $paymentData,
            'enrollmentCode' => $enrollment->enrollmentCode,
        ])
            ->setPaper('A4', 'portrait')
            ->download('comprovativo-inscricao.pdf');
    }
}
