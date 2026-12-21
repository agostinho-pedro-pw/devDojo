<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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
            'searchError' => $search && ! $enrollment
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
    public function storeEnrollment(Request $request): RedirectResponse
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

        $enrollment->load(['course', 'course2', 'course3', 'payment']);
        $enrollment->save();

        // Prepara os dados do comprovativo
        $paymentData = [
            'candidate' => $enrollment->fullName,
            'id_card' => $enrollment->idCard,
            'email' => $enrollment->email,
            'phone' => $enrollment->phone,
            'status' => $enrollment->status,
            'payment_status' => $enrollment->payment?->status ?? 'pendente',
            'enrollment_date' => $enrollment->created_at->format('d/m/Y H:i'),
            'enrollment_code' => $enrollment->enrollmentCode,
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
        $request->session()->put('enrollment_success_id', $enrollment->id);

        return redirect()->route('enrollmentsWeb.success');
    }

    // Mostra a confirmação da inscrição e as respetivas referências.
    public function success(Request $request): View|RedirectResponse
    {
        $enrollmentId = $request->session()->get('enrollment_success_id');

        if (! $enrollmentId) {
            return redirect()->route('enrollmentsWeb.create');
        }

        $enrollment = Enrollment::with(['course', 'course2', 'course3', 'payment'])
            ->find($enrollmentId);

        if (! $enrollment) {
            $request->session()->forget('enrollment_success_id');

            return redirect()->route('enrollmentsWeb.create');
        }

        $paymentData = $request->session()->get('enrollmentReceipts.' . $enrollment->enrollmentCode);

        abort_unless($paymentData, 404);

        return view('site.enrollmentFront.success.index', compact(
            'enrollment',
            'paymentData'
        ));
    }

    // Descarrega o comprovativo da inscrição
    public function downloadEnrollmentReceipt(string $enrollmentCode)
    {
        $enrollmentId = session('enrollment_success_id');
        abort_unless($enrollmentId, 403);

        $enrollment = Enrollment::find($enrollmentId);
        abort_unless($enrollment && $enrollment->enrollmentCode === '#' . $enrollmentCode, 403);

        $paymentData = session('enrollmentReceipts.' . $enrollment->enrollmentCode);

        abort_unless($paymentData, 404);

        return Pdf::loadView('site.paymentReceipt.index', [
            'paymentData' => $paymentData,
        ])
            ->setPaper('A4', 'portrait')
            ->download('comprovativo-inscricao.pdf');
    }
}
