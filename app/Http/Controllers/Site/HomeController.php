<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // chama a home page
    public function home()
    {
        return view('site.home.index');
    }
}
