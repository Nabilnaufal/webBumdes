<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('index');
    }

    public function units(): View
    {
        return view('units');
    }

    public function unit(string $unit): View
    {
        return view('unit-detail', compact('unit'));
    }

    public function umkm(): View
    {
        return view('umkm');
    }

    public function umkmDetail(string $umkm): View
    {
        return view('umkm-detail', compact('umkm'));
    }

    public function product(string $umkm, string $product): View
    {
        return view('product-detail', compact('umkm', 'product'));
    }

    public function agenda(): View
    {
        return view('agenda');
    }
}
