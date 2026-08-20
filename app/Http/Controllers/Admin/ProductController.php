<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function create(string $umkm): View
    {
        return view('admin.product-form', compact('umkm'));
    }

    public function edit(string $umkm, string $product): View
    {
        return view('admin.product-form', compact('umkm', 'product'));
    }
}
