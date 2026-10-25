<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\setting;
use App\Models\Umkm;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class UmkmController extends Controller
{
    public function index(Request $request): View
    {
        $setting = setting::first();
        $search = $request->get('search', '');

        $umkms = Umkm::query()
            ->where('status', 'Aktif')
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q2) use ($search) {
                    $q2->where('nama', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('pemilik', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('umkm', compact('setting', 'umkms', 'search'));
    }

    public function show(Umkm $umkm): View
    {
        if ($umkm->status !== 'Aktif') {
            abort(404);
        }

        $setting  = setting::first();
        $products = $umkm->products()
            ->where('status', 'Tampil')
            ->orderBy('urutan', 'asc')
            ->paginate(6)
            ->withQueryString();

        return view('umkm-detail', compact('setting', 'umkm', 'products'));
    }

    public function product(Umkm $umkm, \App\Models\Product $product): View
    {
        $setting = setting::first();

        return view('product-detail', compact('setting', 'umkm', 'product'));
    }
}
