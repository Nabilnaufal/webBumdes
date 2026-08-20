<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\setting;
use Illuminate\Contracts\View\View;

class UmkmController extends Controller
{
    public function index(): View
    {
        $setting = setting::first();

        return view('admin.umkm', compact('setting'));
    }

    public function create(): View
    {
        $setting = setting::first();

        return view('admin.umkm-create', compact('setting'));
    }

    public function show(string $umkm): View
    {
        $setting = setting::first();

        return view('admin.umkm-detail', compact('setting', 'umkm'));
    }

    public function edit(string $umkm): View
    {
        $setting = setting::first();

        return view('admin.umkm-create', compact('setting', 'umkm'));
    }
}

