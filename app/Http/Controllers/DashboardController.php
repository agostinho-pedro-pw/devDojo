<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\Department;
use App\Models\Course;
use App\Models\Registration;


class DashboardController extends Controller
{
    //
    public function index()
    {
        /* usado para obter o total das entidades */
        $totalEnrollments = Enrollment::count();
        $totalDepartments = Department::count();
        $totalCourses = Course::count();
        $totalRegistration = Registration::Count();

        return view('admin.dashboard.index.index', compact('totalEnrollments', 'totalDepartments', 'totalCourses', 'totalRegistration'));
    }
}
