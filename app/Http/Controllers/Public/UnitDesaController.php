<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\setting;
use Illuminate\Contracts\View\View;

class UnitDesaController extends Controller
{
    public function index(): View
    {
        $setting = setting::first();

        return view('units', compact('setting'));
    }

    public function show(string $unit): View
    {
        $setting = setting::first();

        return view('unit-detail', compact('setting', 'unit'));
    }
}

