<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class EnrollmentController extends Controller
{
    // Lista as inscrições
    public function index(Request $request): View
    {
        $statusOptions = Enrollment::STATUS_OPTIONS;

        $filters = $request->validate([
            'status' => ['nullable', 'string', 'max:255'],
            'paymentStatus' => ['nullable', 'string', Rule::in(['pago', 'naoPago'])],
            'course_id' => ['nullable', 'integer', Rule::exists('courses', 'id')],
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $status = strtolower($filters['status'] ?? '');
        $paymentStatus = $filters['paymentStatus'] ?? '';
        $courseId = isset($filters['course_id']) ? (string) $filters['course_id'] : null;
        $search = trim($filters['search'] ?? '');

        $enrollments = $this->enrollmentsQuery($status, $paymentStatus, $courseId, $search)
            ->paginate(10)
            ->withQueryString();

        $courses = Course::orderBy('courseName')->get();

        return view('admin.enrollments.list.index', compact(
            'enrollments',
            'statusOptions',
            'status',
            'paymentStatus',
            'courseId',
            'search',
            'courses'
        ));
    }

    public function enrollmentsQuery(
        string $status,
        string $paymentStatus,
        ?string $courseId,
        string $search
    ): Builder {
        return Enrollment::with([
            'course',
            'course2',
            'course3',
            'payment',
        ])
            ->status($status)
            ->when($paymentStatus, function ($query) use ($paymentStatus) {
                $query->whereHas('payment', function ($payment) use ($paymentStatus) {
                    $payment->where('status', $paymentStatus);
                });
            })
            ->when($courseId, function ($query) use ($courseId) {
                $query->where(function ($q) use ($courseId) {
                    $q->where('course_id', $courseId)
                        ->orWhere('courseId2', $courseId)
                        ->orWhere('courseId3', $courseId);
                });
            })
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('enrollmentCode', 'like', "%{$search}%")
                        ->orWhere('fullName', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('idCard', 'like', "%{$search}%")
                        ->orWhere('created_at', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhereHas('payment', fn ($payment) => $payment->where(
                            'status',
                            'like',
                            "%{$search}%"
                        ));
                });
            })
            ->orderBy('fullName')
            ->orderBy('id');
    }

    // Abre o formulário de inscrição
    public function create()
    {
        $courses = Course::orderBy('courseName')->get();
        $academicYears = AcademicYear::orderBy('id')->get();

        $activeAcademicYearId = $academicYears->last()?->id;
        $paymentData = session('paymentData');

        return view('admin.enrollments.create.index', compact(
            'courses',
            'academicYears',
            'activeAcademicYearId',
            'paymentData'
        ));
    }

    // Regista uma nova inscrição
    public function store(Request $request)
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

        // Guarda os documentos enviados
        if ($request->hasFile('bi')) {
            $data['idPath'] = $request->file('bi')->store('enrollments/bi', 'local');
        }

        if ($request->hasFile('certificado')) {
            $data['certificatePath'] = $request->file('certificado')->store('enrollments/certificados', 'local');
        }

        // Cria a inscrição
        $enrollment = Enrollment::create($data);

        $enrollment->load(['course', 'course2', 'course3', 'payment']);

        // Prepara os dados do comprovativo
        $paymentData = [
            'candidate' => $enrollment->fullName,
            'id_card' => $enrollment->idCard,
            'email' => $enrollment->email,
            'phone' => $enrollment->phone,
            'status' => $enrollment->status,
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

        // Guarda os dados do comprovativo na sessão
        session()->flash('paymentData', $paymentData);
        session()->put('receiptData', $paymentData);

        return redirect()
            ->route('enrollments.create')
            ->with('success', 'Inscrição criada com sucesso.');
    }

    // Descarrega o comprovativo em PDF
    public function downloadReceipt()
    {
        $paymentData = session('receiptData');

        if (empty($paymentData['candidate']) || empty($paymentData['courses'])) {
            return redirect()
                ->route('enrollments.create')
                ->with('error', 'Dados do comprovativo indisponíveis. Efetue novamente a inscrição.');
        }

        $pdf = Pdf::loadView(
            'admin.enrollments.paymentReceipt.index',
            compact('paymentData')
        )->setPaper('A4', 'portrait');

        session()->forget('receiptData');

        return $pdf->download('comprovativo-inscricao.pdf');
    }

    // Mostra os detalhes de uma inscrição
    public function show(Enrollment $enrollment): View
    {
        $enrollment->load(['course', 'course2', 'course3', 'payment']);

        $nameParts = preg_split(
            '/\s+/',
            trim((string) $enrollment->fullName),
            -1,
            PREG_SPLIT_NO_EMPTY
        ) ?: [];
        $initialParts = count($nameParts) > 1
            ? [$nameParts[0], $nameParts[array_key_last($nameParts)]]
            : $nameParts;
        $initials = collect($initialParts)
            ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');

        $disk = Storage::disk('local');
        $documents = collect([
            [
                'label' => 'Bilhete de Identidade',
                'key' => 'identity',
                'path' => $enrollment->idPath,
            ],
            [
                'label' => 'Certificado de habilitação',
                'key' => 'certificate',
                'path' => $enrollment->certificatePath,
            ],
        ])->map(function (array $document) use ($disk): array {
            $path = $document['path'];
            $exists = is_string($path) && $path !== '' && $disk->exists($path);

            return [
                'label' => $document['label'],
                'key' => $document['key'],
                'exists' => $exists,
                'size' => $exists ? $disk->size($path) : null,
            ];
        })->all();

        return view('admin.enrollments.show.index', compact('enrollment', 'initials', 'documents'));
    }

    public function document(Enrollment $enrollment, string $document): BinaryFileResponse
    {
        $path = match ($document) {
            'identity' => $enrollment->idPath,
            'certificate' => $enrollment->certificatePath,
            default => null,
        };

        $disk = Storage::disk('local');

        abort_if(! $path || ! $disk->exists($path), 404);

        return response()->file($disk->path($path));
    }

    // Carrega os dados da candidatura e prepara a ficha em PDF.
    public function report(Enrollment $enrollment): Response
    {
        // Carrega os cursos pretendidos e o ano lectivo associado, se existirem.
        $enrollment->load(['course', 'course2', 'course3', 'academicYear']);

        // Gera o PDF A4 a partir da view da ficha da candidatura.
        $pdf = Pdf::loadView('admin.enrollments.report.index', [
            'enrollment' => $enrollment,
            'issuedAt' => now(),
        ])->setPaper('A4', 'portrait');

        $code = $enrollment->enrollmentCode ?: $enrollment->id;

        return $pdf->download('ficha-candidatura-'.$code.'.pdf');
    }

    // Abre o formulário de edição
    public function edit(Enrollment $enrollment)
    {
        $courses = Course::orderBy('courseName')->get();

        return view('admin.enrollments.edit.index', compact('enrollment', 'courses'));
    }

    // Atualiza uma inscrição
    public function update(Request $request, Enrollment $enrollment)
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

        // Atualiza os documentos, se forem enviados
        if ($request->hasFile('bi')) {
            $data['idPath'] = $request->file('bi')->store('enrollments/bi', 'local');
        }

        if ($request->hasFile('certificado')) {
            $data['certificatePath'] = $request->file('certificado')->store('enrollments/certificados', 'local');
        }

        $enrollment->update($data);

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Candidatura atualizada com sucesso.');
    }

    // Confirma o pagamento e aprova a candidatura.
    public function verifyPayment(Enrollment $enrollment): RedirectResponse
    {
        abort_unless(
            in_array($enrollment->status, Enrollment::PENDING_STATUSES, true),
            404
        );

        DB::transaction(function () use ($enrollment): void {
            $enrollment->update([
                'status' => Enrollment::APPROVED_STATUS,
            ]);

            $enrollment->payment()->updateOrCreate([], [
                'status' => 'pago',
                'paidAt' => now(),
            ]);
        });

        return back()->with('success', 'Pagamento verificado com sucesso.');
    }

    // Encaminha a candidatura para matrícula
    public function accept(Enrollment $enrollment): RedirectResponse
    {
        abort_unless(
            $enrollment->status === Enrollment::APPROVED_STATUS,
            404
        );

        if ($enrollment->payment?->status !== 'pago') {
            return back()->with('error', 'O pagamento deve estar pago antes de aceitar a inscrição.');
        }

        return redirect()->route('registrations.create', [
            'enrollmentCode' => $enrollment->enrollmentCode,
        ]);
    }

    // Elimina uma inscrição
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Candidatura eliminada com sucesso.');
    }
}
