<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('frontend.pages.home');
    }

    public function login(): View
    {
        return view('frontend.pages.login');
    }

    public function peta(): View
    {
        return view('frontend.pages.peta');
    }
}
