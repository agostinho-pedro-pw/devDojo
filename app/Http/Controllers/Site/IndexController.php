<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    //
    public function index()
    {
        return view('site.home.index');
    }
    public function check()
    {
        return view('site.checkEnrollments.index');
    }
}
