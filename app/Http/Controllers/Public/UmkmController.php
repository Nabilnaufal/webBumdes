<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class UmkmController extends Controller
{
    public function index(): View
    {
        return view('umkm');
    }

    public function show(string $umkm): View
    {
        return view('umkm-detail', compact('umkm'));
    }

    public function product(string $umkm, string $product): View
    {
        return view('product-detail', compact('umkm', 'product'));
    }
}
