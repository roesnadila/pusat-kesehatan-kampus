<?php

namespace App\Http\Controllers;

use App\Models\HealthService;
use Illuminate\View\View;

class PageController extends Controller
{
    public function profile(): View
    {
        $serviceCount = HealthService::active()->count();

        return view('pages.profile', compact('serviceCount'));
    }

    public function contact(): View
    {
        return view('pages.contact');
    }
}
