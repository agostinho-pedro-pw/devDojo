<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\Department;
use App\Models\Course;

class DashboardController extends Controller
{
    //
    public function index()
    {
        $totalEnrollments = Enrollment::count();
        $totalDepartments = Department::count();
        $totalCourses = Course::count();

        return view('admin.dashboard.index.index', compact('totalEnrollments', 'totalDepartments', 'totalCourses'));
    }
}
