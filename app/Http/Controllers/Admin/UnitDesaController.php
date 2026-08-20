<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\setting;
use Illuminate\Contracts\View\View;

class UnitDesaController extends Controller
{
    public function index(): View
    {
        $setting = setting::first();

        return view('admin.units', compact('setting'));
    }

    public function create(): View
    {
        $setting = setting::first();

        return view('admin.units-form', compact('setting'));
    }

    public function edit(string $unit): View
    {
        $setting = setting::first();

        return view('admin.units-form', compact('setting', 'unit'));
    }
}

