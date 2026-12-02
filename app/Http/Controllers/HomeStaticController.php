<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeStaticController extends Controller
{
    public function home(): View
    {
        return view('home-static.index');
    }

    public function damageReport(): View
    {
        return view('home-static.pelaporan-kerusakan');
    }

    public function reportResponse(): View
    {
        return view('home-static.respons-pelaporan');
    }

    public function login(): View
    {
        return view('home-static.login');
    }
}
