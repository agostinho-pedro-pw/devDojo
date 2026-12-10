<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EnrollmentController extends Controller
{
    /**
     * Listar todas as inscrições.
     */
    public function index()
    {
        $enrollments = Enrollment::with([
            'course',
            'course2',
            'course3',
        ])
            ->where('status', 'pendente')
            ->orderByDesc('id')
            ->get();

        return view(
            'admin.enrollments.list.index',
            compact('enrollments')
        );
    }

    /**
     * Mostrar formulário de inscrição.
     */
    public function create()
    {
        $courses = Course::orderBy('courseName')->get();

        // Vem de session()->flash() no store(): dura só um pedido.
        $paymentData = session('paymentData');

        return view(
            'admin.enrollments.create.index',
            compact('courses', 'paymentData')
        );
    }

    /**
     * Registar nova inscrição.
     */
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

        // Guardar Bilhete de Identidade.
        if ($request->hasFile('bi')) {
            $data['idPath'] = $request->file('bi')
                ->store('enrollments/bi', 'local');
        }

        // Guardar certificado.
        if ($request->hasFile('certificado')) {
            $data['certificatePath'] = $request->file('certificado')
                ->store('enrollments/certificados', 'local');
        }

        // Criar inscrição.
        $enrollment = Enrollment::create($data);

        // Gerar código da inscrição.
        $year = now()->format('y');
        $enrollment->enrollmentCode = sprintf(
            '#%03d%s',
            random_int(0, 999),
            $year
        );

        $enrollment->load([
            'course',
            'course2',
            'course3',
        ]);

        $enrollment->save();

        // Preparar dados do comprovativo.
        $paymentData = [
            'candidate' => $enrollment->fullName,

            'courses' => collect([
                $enrollment->course,
                $enrollment->course2,
                $enrollment->course3,
            ])
                ->filter()
                ->values()
                ->map(fn ($course, $index) => [
                    'number' => $index + 1,
                    'name' => $course->courseName,
                    'reference' => '1'.collect(range(1, 19))
                        ->map(fn () => random_int(0, 9))
                        ->implode(''),
                ])
                ->all(),
        ];

        // Dados para o modal (mostrados uma só vez).
        session()->flash('paymentData', $paymentData);

        // Dados para o download do PDF (ficam até descarregar).
        session()->put('receiptData', $paymentData);

        return redirect()
            ->route('enrollments.create')
            ->with('success', 'Inscrição criada com sucesso.');
    }

    /**
     * Descarregar comprovativo de inscrição em PDF.
     */
    public function downloadReceipt()
    {
        $paymentData = session('receiptData');

        if (
            empty($paymentData) ||
            empty($paymentData['candidate']) ||
            empty($paymentData['courses'])
        ) {
            return redirect()
                ->route('enrollments.create')
                ->with(
                    'error',
                    'Os dados do comprovativo já não estão disponíveis. Efetue novamente a inscrição.'
                );
        }

        try {
            $pdf = Pdf::loadView(
                'admin.enrollments.paymentReceipt.index',
                compact('paymentData')
            );

            $pdf->setPaper('A4', 'portrait');

            // Limpar os dados do comprovativo depois de gerar o PDF.
            session()->forget('receiptData');

            return $pdf->download(
                'comprovativo-inscricao.pdf'
            );
        } catch (\Throwable $e) {

            Log::error('Erro ao gerar comprovativo PDF', [
                'mensagem' => $e->getMessage(),
                'ficheiro' => $e->getFile(),
                'linha' => $e->getLine(),
            ]);

            return redirect()
                ->route('enrollments.create')
                ->with(
                    'error',
                    'Ocorreu um erro ao gerar o PDF. Consulte o registo de erros.'
                );
        }
    }

    /**
     * Mostrar detalhes da inscrição.
     */
    public function show(Enrollment $enrollment)
    {
        $enrollment->load([
            'course',
            'course2',
            'course3',
        ]);

        return view(
            'admin.enrollments.show.index',
            compact('enrollment')
        );
    }

    /**
     * Editar inscrição.
     */
    public function edit(Enrollment $enrollment)
    {
        $courses = Course::orderBy('courseName')->get();

        return view(
            'admin.enrollments.edit.index',
            compact('enrollment', 'courses')
        );
    }

    /**
     * Atualizar inscrição.
     */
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

        if ($request->hasFile('bi')) {
            $data['idPath'] = $request->file('bi')
                ->store('enrollments/bi', 'local');
        }

        if ($request->hasFile('certificado')) {
            $data['certificatePath'] = $request->file('certificado')
                ->store('enrollments/certificados', 'local');
        }

        $enrollment->update($data);

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Candidatura atualizada com sucesso.');
    }

    /**
     * Aceitar candidatura.
     */
    public function accept(Enrollment $enrollment)
    {
        if ($enrollment->status !== 'aceite') {
            $enrollment->update([
                'status' => 'aceite',
            ]);
        }

        return redirect()
            ->route('registrations.create', ['enrollment' => $enrollment->id])
            ->with('success', 'Candidatura aceite com sucesso.');
    }

    /**
     * Eliminar inscrição.
     */
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Candidatura eliminada com sucesso.');
    }
}
