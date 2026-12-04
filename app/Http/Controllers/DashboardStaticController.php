<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class DashboardStaticController extends Controller
{
    public function index(): View
    {
        return view('dashboard-static.index');
    }

    public function dasherKit(): View
    {
        return view('dasher-kit.index');
    }
}
