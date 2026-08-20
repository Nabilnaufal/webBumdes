<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class UnitDesaController extends Controller
{
    public function index(): View
    {
        return view('admin.units');
    }

    public function create(): View
    {
        return view('admin.units-form');
    }

    public function edit(string $unit): View
    {
        return view('admin.units-form', compact('unit'));
    }
}
