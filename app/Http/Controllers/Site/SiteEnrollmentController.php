<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Registration;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SiteEnrollmentController extends Controller
{
    public function create(): View
    {
        return view('site.enrollmentFront.index', [
            'courses' => Course::orderBy('courseName')->get(),
            'enrollmentCode' => session('enrollmentCode'),
        ]);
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

        return redirect()
            ->route('site.inscricao')
            ->with('enrollmentCode', $enrollmentCode);
    }
}
