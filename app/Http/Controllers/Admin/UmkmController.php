<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class UmkmController extends Controller
{
    public function index(): View
    {
        return view('admin.umkm');
    }

    public function create(): View
    {
        return view('admin.umkm-create');
    }

    public function show(string $umkm): View
    {
        return view('admin.umkm-detail', compact('umkm'));
    }

    public function edit(string $umkm): View
    {
        return view('admin.umkm-create', compact('umkm'));
    }
}
