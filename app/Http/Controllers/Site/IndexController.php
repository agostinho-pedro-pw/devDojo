<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class IndexController extends Controller
{
    // Acessa a página inicial
    public function index()
    {
        return view('site.home.index');
    }

    // Consulta inscrições
    public function check(Request $request): View
    {
        $request->session()->forget('enrollment_check_id');
        $search = trim($request->input('name', ''));

        $enrollment = null;

        if ($search) {
            $enrollment = Enrollment::with(['course', 'course2', 'course3', 'payment'])
                ->where(function ($query) use ($search) {
                    $query->where('enrollmentCode', strtoupper($search))
                        ->orWhere('idCard', strtoupper($search));
                })
                ->first();

            if ($enrollment) {
                $request->session()->put('enrollment_check_id', $enrollment->id);
            }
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

        // Campo desativado no formulário: usa o ano lectivo mais recente
        $data['academic_year_id'] = AcademicYear::orderBy('id')->get()->last()?->id;
        $data['courseId2'] = $request->courseId2 ?: null;
        $data['courseId3'] = $request->courseId3 ?: null;

        if ($request->hasFile('bi')) {
            $data['idPath'] = $request->file('bi')->store('enrollments/bi', 'local');
        }

        if ($request->hasFile('certificado')) {
            $data['certificatePath'] = $request->file('certificado')->store('enrollments/certificados', 'local');
        }

        $enrollment = Enrollment::create($data);

        $enrollment->enrollmentCode = sprintf('CAND-%03d-%s', $enrollment->id, now()->format('y'));

        $enrollment->load(['course', 'course2', 'course3', 'payment']);
        $enrollment->save();

        $paymentData = $this->buildReceiptData($enrollment);

        session()->put('enrollmentReceipts.'.$enrollment->enrollmentCode, $paymentData);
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

        $paymentData = $request->session()->get('enrollmentReceipts.'.$enrollment->enrollmentCode);

        abort_unless($paymentData, 404);

        return view('site.enrollmentFront.success.index', compact(
            'enrollment',
            'paymentData'
        ));
    }

    // Descarrega o comprovativo da inscrição
    public function downloadEnrollmentReceipt(Request $request, string $enrollmentCode): Response
    {
        $enrollmentIds = array_filter([
            $request->session()->get('enrollment_success_id'),
            $request->session()->get('enrollment_check_id'),
        ]);

        $enrollment = Enrollment::with(['course', 'course2', 'course3', 'payment'])
            ->where('enrollmentCode', $enrollmentCode)
            ->whereIn('id', $enrollmentIds)
            ->first();

        abort_unless($enrollment, 403);

        $receiptSessionKey = 'enrollmentReceipts.'.$enrollment->enrollmentCode;
        $paymentData = $request->session()->get($receiptSessionKey);

        if (! $paymentData) {
            $paymentData = $this->buildReceiptData($enrollment);
            $request->session()->put($receiptSessionKey, $paymentData);
        }

        // Reúne os mesmos dados do comprovativo em texto para leitura offline.
        $qrCodeLines = [
            'Código da inscrição: '.$paymentData['enrollment_code'],
            'Nome do candidato: '.$paymentData['candidate'],
            'Número do BI: '.$paymentData['id_card'],
            'Email: '.$paymentData['email'],
            'Telefone: '.$paymentData['phone'],
        ];

        foreach ($paymentData['courses'] as $course) {
            if (! filled($course['name'] ?? null)) {
                continue;
            }

            $qrCodeLines[] = 'Opção '.$course['number'].': '.$course['name'];
            $qrCodeLines[] = 'Referência RUPE do curso '.$course['name'].': RUPE '
                .$course['number'].': '.$course['reference'];
        }

        $qrCodeLines[] = 'Estado da inscrição: '.ucfirst($paymentData['status']);
        $qrCodeLines[] = 'Pagamento: '.($paymentData['paymentStatus'] === 'pago' ? 'Pago' : 'Não pago');
        $qrCodeLines[] = 'Data da inscrição: '.$paymentData['enrollment_date'];

        $qrCode = base64_encode(
            QrCode::format('svg')
                ->encoding('UTF-8')
                ->size(150)
                ->generate(implode("\n", $qrCodeLines))
        );

        return Pdf::loadView('site.paymentReceipt.index', [
            'paymentData' => $paymentData,
            'qrCode' => $qrCode,
        ])
            ->setPaper('A4', 'portrait')
            ->download('comprovativo-inscricao.pdf');
    }

    /**
     * @return array{
     *     candidate: ?string,
     *     id_card: ?string,
     *     email: ?string,
     *     phone: ?string,
     *     status: string,
     *     paymentStatus: string,
     *     enrollment_date: string,
     *     enrollment_code: ?string,
     *     courses: list<array{number: int, name: string, reference: string}>
     * }
     */
    private function buildReceiptData(Enrollment $enrollment): array
    {
        $paymentData = [
            'candidate' => $enrollment->fullName,
            'id_card' => $enrollment->idCard,
            'email' => $enrollment->email,
            'phone' => $enrollment->phone,
            'status' => $enrollment->status ?? 'pendente',
            'paymentStatus' => $enrollment->payment?->status ?? 'naoPago',
            'enrollment_date' => $enrollment->created_at->format('d/m/Y H:i'),
            'enrollment_code' => $enrollment->enrollmentCode,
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

        return $paymentData;
    }
}
