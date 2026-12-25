<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        $facilities = Facility::active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(8);

        return view('pages.facilities.index', compact('facilities'));
    }
}
