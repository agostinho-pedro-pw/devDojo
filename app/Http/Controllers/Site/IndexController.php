<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    // acessa a home page
    public function index()
    {
        return view('site.home.index');
    }

    // acessa a view consultar inscrições
    public function check()
    {
        return view('site.checkEnrollments.index');
    }

    public function enrollmentsWeb(): View
    {
        $academicYears = AcademicYear::orderBy('id')->get();
        $courses = Course::orderBy('courseName')->get();
        $activeAcademicYearId = $academicYears->last()?->id;

        return view('site.enrollmentsWeb.index', compact('academicYears', 'activeAcademicYearId', 'courses'));
    }

    public function storeEnrollment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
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
        $data['courseId2'] = $request->input('courseId2') ?: null;
        $data['courseId3'] = $request->input('courseId3') ?: null;
        $data['academic_year_id'] = $validated['academic_year_id'];

        if ($request->hasFile('bi')) {
            $data['idPath'] = $request->file('bi')->store('enrollments/bi', 'local');
        }

        if ($request->hasFile('certificado')) {
            $data['certificatePath'] = $request->file('certificado')->store('enrollments/certificados', 'local');
        }

        $enrollment = Enrollment::create($data);
        $enrollment->enrollmentCode = sprintf(
            '#%03d%s',
            random_int(0, 999),
            now()->format('y')
        );
        $enrollment->save();

        return redirect()
            ->route('enrollmentsWeb.create')
            ->with('success', 'Inscrição submetida com sucesso.');
    }
}
