<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SiteEnrollmentController extends Controller
{
    public function create(): View
    {
        return view('site.enrollmentFront.index', [
            'courses' => Course::orderBy('courseName')->get(),
            'paymentData' => session('paymentData'),
        ]);
    }

    public function search(Request $request): View|RedirectResponse
    {
        // Valida o código de inscrição ou o BI submetido no formulário.
        $validated = $request->validate([
            'search' => ['required', 'string'],
        ]);

        // Pesquisa a inscrição pelo código ou pelo BI e carrega os cursos escolhidos.
        $enrollment = Enrollment::with(['course', 'course2', 'course3'])
            ->where('enrollmentCode', $validated['search'])
            ->orWhere('idCard', $validated['search'])
            ->first();

        if (! $enrollment) {
            return redirect()
                ->route('checkout')
                ->withInput()
                ->withErrors(['search' => 'O número de candidatura ou de bilhete está incorreto. Tente novamente.']);
        }

        return view('site.checkEnrollments.index', ['enrollment' => $enrollment]);
    }

    public function store(Request $request): RedirectResponse
    {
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

        if ($request->hasFile('bi')) {
            $data['idPath'] = $request->file('bi')->store('enrollments/bi', 'local');
        }

        if ($request->hasFile('certificado')) {
            $data['certificatePath'] = $request->file('certificado')->store('enrollments/certificados', 'local');
        }

        do {
            $enrollmentCode = sprintf('#%03d%s', random_int(0, 999), now()->format('y'));
        } while (Enrollment::withTrashed()->where('enrollmentCode', $enrollmentCode)->exists());

        $data['status'] = 'pendente';

        $enrollment = new Enrollment($data);
        $enrollment->enrollmentCode = $enrollmentCode;
        $enrollment->save();

        $enrollment->load(['course', 'course2', 'course3']);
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

        session()->flash('paymentData', $paymentData);
        session()->put('enrollmentReceiptId', $enrollment->id);
        session()->put('enrollmentReceiptData', $paymentData);

        return redirect()
            ->route('enrollmentsWeb.create');
    }

    public function receipt(): Response
    {
        $enrollmentId = session('enrollmentReceiptId');
        abort_unless($enrollmentId, 404);

        $enrollment = Enrollment::findOrFail($enrollmentId);
        $paymentData = session('enrollmentReceiptData');
        abort_unless(is_array($paymentData) && isset($paymentData['courses']), 404);
        $paymentData['candidate'] = $enrollment->fullName;

        $pdf = Pdf::loadView('admin.enrollments.paymentReceipt.index', compact('paymentData'))
            ->setPaper('A4', 'portrait');

        session()->forget(['enrollmentReceiptId', 'enrollmentReceiptData']);

        return $pdf->download('comprovativo-inscricao.pdf');
    }
}
