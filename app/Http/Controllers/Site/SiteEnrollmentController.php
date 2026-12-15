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
    // Mostra o formulário de inscrição online
    public function create(): View
    {
        return view('site.enrollmentFront.index', [
            'courses' => Course::orderBy('courseName')->get(),
            'paymentData' => session('paymentData'),
        ]);
    }

    // Consulta uma inscrição pelo código ou pelo BI
    public function search(Request $request): View|RedirectResponse
    {
        $request->validate([
            'search' => ['required', 'string'],
        ]);

        $search = $request->search;

        // Procura pelo código OU pelo BI e já traz os 3 cursos
        $enrollment = Enrollment::with(['course', 'course2', 'course3'])
            ->where('enrollmentCode', $search)
            ->orWhere('idCard', $search)
            ->first();

        // Não encontrou: volta à página com a mensagem de erro
        if (! $enrollment) {
            return redirect()
                ->route('checkout')
                ->withInput()
                ->withErrors(['search' => 'O número de candidatura ou de bilhete está incorreto. Tente novamente.']);
        }

        return view('site.checkEnrollments.index', ['enrollment' => $enrollment]);
    }

    // Guarda a inscrição online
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

        // Guarda os ficheiros (BI e certificado), se existirem
        if ($request->hasFile('bi')) {
            $data['idPath'] = $request->file('bi')->store('enrollments/bi', 'local');
        }

        if ($request->hasFile('certificado')) {
            $data['certificatePath'] = $request->file('certificado')->store('enrollments/certificados', 'local');
        }

        // Estado inicial da inscrição
        $data['status'] = 'pendente';

        $enrollment = new Enrollment($data);
        $enrollment->enrollmentCode = $this->newEnrollmentCode();
        $enrollment->save();

        // Dados do modal e do comprovativo (um RUPE por curso)
        $paymentData = $this->makePaymentData($enrollment);

        session()->flash('paymentData', $paymentData);
        session()->put('enrollmentReceiptId', $enrollment->id);
        session()->put('enrollmentReceiptData', $paymentData);

        return redirect()->route('enrollmentsWeb.create');
    }

    // Descarrega o comprovativo em PDF
    public function receipt(): Response
    {
        $enrollmentId = session('enrollmentReceiptId');
        $paymentData = session('enrollmentReceiptData');

        // Sem dados na sessão não há comprovativo
        abort_unless($enrollmentId && is_array($paymentData), 404);

        $paymentData['candidate'] = Enrollment::findOrFail($enrollmentId)->fullName;

        $pdf = Pdf::loadView('admin.enrollments.paymentReceipt.index', compact('paymentData'))
            ->setPaper('A4', 'portrait');

        // O comprovativo só pode ser descarregado uma vez
        session()->forget(['enrollmentReceiptId', 'enrollmentReceiptData']);

        return $pdf->download('comprovativo-inscricao.pdf');
    }

    // Gera um código único, ex.: #12526 (3 números + ano com 2 dígitos)
    private function newEnrollmentCode(): string
    {
        do {
            $code = sprintf('#%03d%s', random_int(0, 999), now()->format('y'));
        } while (Enrollment::withTrashed()->where('enrollmentCode', $code)->exists());

        return $code;
    }

    // Monta o nome do candidato e a referência RUPE de cada curso escolhido
    private function makePaymentData(Enrollment $enrollment): array
    {
        $enrollment->load(['course', 'course2', 'course3']);

        $paymentData = [
            'candidate' => $enrollment->fullName,
            'courses' => [],
        ];

        foreach ([$enrollment->course, $enrollment->course2, $enrollment->course3] as $course) {
            // Ignora os cursos que não foram escolhidos
            if (! $course) {
                continue;
            }

            $paymentData['courses'][] = [
                'number' => count($paymentData['courses']) + 1,
                'name' => $course->courseName,
                'reference' => '1' . random_int(1000000000, 9999999999) . random_int(100000000, 999999999),
            ];
        }

        return $paymentData;
    }
}
