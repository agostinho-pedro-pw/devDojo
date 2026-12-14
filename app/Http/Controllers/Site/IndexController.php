<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    // chama a home page
    public function home()
    {
        return view('site.home.index');
    }
    // Chama a view consultar inscrição
    public function checkEnrollment()
    {
        return view('site.checkEnrollments.index');
    }
}
