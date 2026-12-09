<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('frontend.pages.home');
    }

    public function damageReport(): View
    {
        return view('frontend.pages.pelaporan-kerusakan');
    }

    public function reportResponse(): View
    {
        return view('frontend.pages.respons-pelaporan');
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
