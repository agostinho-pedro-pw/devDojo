<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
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
}
