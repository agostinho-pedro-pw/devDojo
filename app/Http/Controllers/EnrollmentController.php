<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index()
    {
        session()->forget('paymentData');

        $enrollments = Enrollment::with(['course', 'course2', 'course3'])
            ->orderByDesc('id')
            ->get();

        return view('admin.enrollments.list.index', compact('enrollments'));
    }

    public function create()
    {
        $courses = Course::orderBy('courseName')->get();
        $paymentData = session('paymentData');

        return view(
            'admin.enrollments.create.index',
            compact('courses', 'paymentData')
        );
    }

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

        if ($request->hasFile('bi')) {
            $data['idPath'] = $request->file('bi')->store('enrollments/bi', 'local');
        }

        if ($request->hasFile('certificado')) {
            $data['certificatePath'] = $request->file('certificado')
                ->store('enrollments/certificados', 'local');
        }

        $enrollment = Enrollment::create($data);

        $enrollment->enrollmentCode = sprintf(
            'INS-%s-%06d',
            now()->format('y'),
            $enrollment->id
        );

        $enrollment->load(['course', 'course2', 'course3']);
        $enrollment->save();

        $paymentData = [
            'candidate' => $enrollment->fullName,
            'courses' => collect([
                $enrollment->course,
                $enrollment->course2,
                $enrollment->course3,
            ])
                ->filter()
                ->values()
                ->map(fn($course, $index) => [
                    'number' => $index + 1,
                    'name' => $course->courseName,
                    'reference' => '1' . collect(range(1, 19))
                        ->map(fn() => random_int(0, 9))
                        ->implode(''),
                ])
                ->all(),
        ];

        session()->put('paymentData', $paymentData);

        return redirect()
            ->route('enrollments.create')
            ->with('success', 'Inscrição criada com sucesso.');
    }

    public function downloadReceipt()
    {
        $paymentData = session('paymentData');

        if (!$paymentData) {
            return redirect()
                ->route('enrollments.create')
                ->with('error', 'Os dados do comprovativo já não estão disponíveis.');
        }

        return Pdf::loadView(
            'admin.enrollments.paymentReceipt.index',
            compact('paymentData')
        )
            ->setPaper('a4')
            ->download('comprovativo-inscricao.pdf');
    }

    public function show(Enrollment $enrollment)
    {
        $enrollment->load(['course', 'course2', 'course3']);

        return view('admin.enrollments.show.index', compact('enrollment'));
    }

    public function edit(Enrollment $enrollment)
    {
        $courses = Course::orderBy('courseName')->get();

        return view('admin.enrollments.edit.index', compact('enrollment', 'courses'));
    }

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
            $data['idPath'] = $request->file('bi')->store('enrollments/bi', 'local');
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

    public function accept(Enrollment $enrollment)
    {
        $enrollment->update(['status' => 'accepted']);

        return redirect()
            ->route('add-students', $enrollment)
            ->with('success', 'Candidatura aceite com sucesso.');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Candidatura eliminada com sucesso.');
    }
}
