<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\setting;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function create(string $umkm): View
    {
        $setting = setting::first();

        return view('admin.product-form', compact('setting', 'umkm'));
    }

    public function edit(string $umkm, string $product): View
    {
        $setting = setting::first();

        return view('admin.product-form', compact('setting', 'umkm', 'product'));
    }
}

