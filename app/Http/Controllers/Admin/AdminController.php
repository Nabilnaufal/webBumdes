<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard');
    }

    public function units(): View
    {
        return view('admin.units');
    }

    public function createUnit(): View
    {
        return view('admin.units-form');
    }

    public function editUnit(string $unit): View
    {
        return view('admin.units-form', compact('unit'));
    }

    public function umkm(): View
    {
        return view('admin.umkm');
    }

    public function createUmkm(): View
    {
        return view('admin.umkm-create');
    }

    public function createProduct(string $umkm): View
    {
        return view('admin.product-form', compact('umkm'));
    }

    public function users(): View
    {
        return view('admin.users');
    }

    public function createUser(): View
    {
        return view('admin.user-form');
    }

    public function agenda(): View
    {
        return view('admin.agenda');
    }

    public function createAgenda(): View
    {
        return view('admin.agenda-form');
    }

    public function settings(): View
    {
        return view('admin.settings');
    }
}
