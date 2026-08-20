<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class UnitDesaController extends Controller
{
    public function index(): View
    {
        return view('units');
    }

    public function show(string $unit): View
    {
        return view('unit-detail', compact('unit'));
    }
}
