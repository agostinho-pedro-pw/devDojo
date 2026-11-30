<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    // Lista as inscrições.
    public function index()
    {
        // foi usado 'esc' para ordenar os departamentos por ordem de criação, do mais antigo para o mais recente.
        $enrollments = Enrollment::with('course')
            ->orderBy('id', 'esc')
            ->get();

        return view('admin.enrollments.all-enrollments.index', compact('enrollments'));
    }

    // Formulário de criação.
    public function create()
    {
        $courses = Course::orderBy('courseName')->get();

        return view('admin.enrollments.add-enrollment.index', compact('courses'));
    }

    // Guarda uma nova inscrição.
    public function store(Request $request)
    {
        $data = $request->only([
            'fullName',
            'dateOfBirth',
            'phone',
            'email',
            'gender',
            'course_id',
        ]);

        if ($request->hasFile('bi')) {
            $data['biPath'] = $request->file('bi')->store('enrollments/bi', 'local');
        }

        if ($request->hasFile('certificado')) {
            $data['certificadoPath'] = $request->file('certificado')
                ->store('enrollments/certificados', 'local');
        }

        $data['applicationDate'] = now()->toDateString();

        Enrollment::create($data);

        return redirect()->route('enrollments.index')
            ->with('success', 'Inscrição criada com sucesso.');
    }

    // Detalhes da inscrição.
    public function show(Enrollment $enrollment)
    {
        $enrollment->load('course');

        return view('admin.enrollments.enrollment-info.index', compact('enrollment'));
    }

    // Formulário de edição.
    public function edit(Enrollment $enrollment)
    {
        $courses = Course::orderBy('courseName')->get();

        return view(
            'admin.enrollments.edit-enrollment.index',
            compact('enrollment', 'courses')
        );
    }

    // Atualiza a inscrição.
    public function update(Request $request, Enrollment $enrollment)
    {
        $data = $request->only([
            'fullName',
            'dateOfBirth',
            'phone',
            'email',
            'gender',
            'course_id',
        ]);

        if ($request->hasFile('bi')) {
            $data['biPath'] = $request->file('bi')->store('enrollments/bi', 'local');
        }

        if ($request->hasFile('certificado')) {
            $data['certificadoPath'] = $request->file('certificado')
                ->store('enrollments/certificados', 'local');
        }

        $enrollment->update($data);

        return redirect()->route('enrollments.index')
            ->with('success', 'Candidatura atualizada com sucesso.');
    }

    // Aceita a candidatura.
    public function accept(Enrollment $enrollment)
    {
        $enrollment->update(['status' => 'accepted']);

        return redirect()->route('enrollments.index')
            ->with('success', 'Candidatura aceite com sucesso.');
    }

    // Elimina a inscrição.
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()->route('enrollments.index')
            ->with('success', 'Candidatura eliminada com sucesso.');
    }
}
