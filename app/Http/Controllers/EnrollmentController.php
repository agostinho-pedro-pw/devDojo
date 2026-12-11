<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    // Listar inscrições com filtro por estado.
    public function index()
    {
        $statusOptions = [
            '' => 'Estado',
            'pendente' => 'Pendentes',
            'Aceite' => 'ACEITES',
        ];

        $status = (string) request('status');

        $enrollments = Enrollment::with(['course', 'course2', 'course3'])
            ->when($status !== '', fn ($query) => $query->whereIn(
                'status',
                strtolower($status) === 'pendente'
                    ? Enrollment::PENDING_STATUSES
                    : [$status, strtolower($status)]
            ))
            ->orderByDesc('id')
            ->paginate(7)
            ->withQueryString();

        return view('admin.enrollments.list.index', compact(
            'enrollments',
            'statusOptions',
            'status'
        ));
    }

    // Mostrar formulário de inscrição.
    public function create()
    {
        $courses = Course::orderBy('courseName')->get();
        $paymentData = session('paymentData');

        return view('admin.enrollments.create.index', compact('courses', 'paymentData'));
    }

    // Registar nova inscrição e guardar documentos.
    public function store(Request $request)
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

        // Guardar documentos enviados.
        if ($request->hasFile('bi')) {
            $data['idPath'] = $request->file('bi')->store('enrollments/bi', 'local');
        }

        if ($request->hasFile('certificado')) {
            $data['certificatePath'] = $request->file('certificado')->store('enrollments/certificados', 'local');
        }

        // Criar inscrição e gerar código.
        $enrollment = Enrollment::create($data);

        $enrollment->enrollmentCode = sprintf(
            '#%03d%s',
            random_int(0, 999),
            now()->format('y')
        );

        $enrollment->load(['course', 'course2', 'course3']);
        $enrollment->save();

        // Preparar dados do comprovativo.
        $paymentData = [
            'candidate' => $enrollment->fullName,
            'courses' => [],
        ];

        foreach ([$enrollment->course, $enrollment->course2, $enrollment->course3] as $course) {
            if ($course) {
                $paymentData['courses'][] = [
                    'number' => count($paymentData['courses']) + 1,
                    'name' => $course->courseName,
                    'reference' => '1'.random_int(1000000000000000000, 9999999999999999999),
                ];
            }
        }

        // Guardar dados para o modal e o download do PDF.
        session()->flash('paymentData', $paymentData);
        session()->put('receiptData', $paymentData);

        return redirect()
            ->route('enrollments.create')
            ->with('success', 'Inscrição criada com sucesso.');
    }

    // Gerar e descarregar comprovativo em PDF.
    public function downloadReceipt()
    {
        $paymentData = session('receiptData');

        if (empty($paymentData['candidate']) || empty($paymentData['courses'])) {
            return redirect()
                ->route('enrollments.create')
                ->with('error', 'Dados do comprovativo indisponíveis. Efetue novamente a inscrição.');
        }

        $pdf = Pdf::loadView('admin.enrollments.paymentReceipt.index', compact('paymentData'))
            ->setPaper('A4', 'portrait');

        session()->forget('receiptData');

        return $pdf->download('comprovativo-inscricao.pdf');
    }

    // Mostrar detalhes da inscrição.
    public function show(Enrollment $enrollment)
    {
        $enrollment->load(['course', 'course2', 'course3']);

        return view('admin.enrollments.show.index', compact('enrollment'));
    }

    // Mostrar formulário de edição.
    public function edit(Enrollment $enrollment)
    {
        $courses = Course::orderBy('courseName')->get();

        return view('admin.enrollments.edit.index', compact('enrollment', 'courses'));
    }

    // Atualizar dados da inscrição.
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

        // Atualizar documentos, caso sejam enviados novos ficheiros.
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

    // Encaminhar a candidatura para confirmação dos dados da matrícula.
    public function accept(Enrollment $enrollment)
    {
        abort_unless(
            in_array($enrollment->status, Enrollment::PENDING_STATUSES, true),
            404
        );

        return redirect()
            ->route('registrations.create', ['enrollmentCode' => $enrollment->enrollmentCode]);
    }

    // Eliminar inscrição.
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Candidatura eliminada com sucesso.');
    }
}
