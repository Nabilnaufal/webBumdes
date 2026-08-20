<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\setting;
use Illuminate\Contracts\View\View;

class UmkmController extends Controller
{
    public function index(): View
    {
        $setting = setting::first();

        return view('umkm', compact('setting'));
    }

    public function show(string $umkm): View
    {
        $setting = setting::first();

        return view('umkm-detail', compact('setting', 'umkm'));
    }

    public function product(string $umkm, string $product): View
    {
        $setting = setting::first();

        return view('product-detail', compact('setting', 'umkm', 'product'));
    }
}

