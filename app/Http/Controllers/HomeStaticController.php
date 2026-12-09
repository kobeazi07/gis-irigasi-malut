<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeStaticController extends Controller
{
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
}
