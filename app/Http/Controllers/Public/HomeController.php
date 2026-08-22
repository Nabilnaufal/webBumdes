<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\setting;
use App\Models\Umkm;
use App\Models\UnitDesa;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $setting = setting::first();

        $units = UnitDesa::where('status', 'Aktif')
            ->orderBy('urutan')
            ->limit(3)
            ->get();

        $umkms = Umkm::where('status', 'Aktif')
            ->orderBy('tampil_beranda', 'desc')
            ->limit(3)
            ->get();

        return view('index', compact('setting', 'units', 'umkms'));
    }
}
