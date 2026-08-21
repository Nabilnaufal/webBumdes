<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\setting;
use App\Models\Umkm;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UmkmController extends Controller
{
    public function index(): View
    {
        $setting = setting::first();
        $umkms = Umkm::query()
            ->where('status', 'Aktif')
            ->latest()
            ->get();

        return view('umkm', compact('setting', 'umkms'));
    }

    public function show(Umkm $umkm): View
    {
        if ($umkm->status !== 'Aktif') {
            throw new NotFoundHttpException();
        }

        $setting = setting::first();

        return view('umkm-detail', compact('setting', 'umkm'));
    }

    public function product(string $umkm, string $product): View
    {
        $setting = setting::first();

        return view('product-detail', compact('setting', 'umkm', 'product'));
    }
}

