<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Registration;
use App\Models\SchoolClass;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    //
    public function index(): View
    {
        /* usado para obter o total das entidades */
        $totalEnrollments = Enrollment::count();
        $totalCourses = Course::count();
        $totalRegistration = Registration::Count();
        $totalSchoolClass = SchoolClass::Count();

        $recentRegistrations = Registration::with('course')
            ->latest()
            ->take(5)
            ->get();
        $popularCourses = Course::withCount('registrations')
            ->orderByDesc('registrations_count')
            ->take(5)
            ->get();

        return view('admin.dashboard.index.index', compact(
            'totalEnrollments',
            'totalCourses',
            'totalRegistration',
            'totalSchoolClass',
            'recentRegistrations',
            'popularCourses'
        ));
    }
}
