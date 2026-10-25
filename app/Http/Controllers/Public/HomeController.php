<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BumdesProduct;
use App\Models\setting;
use App\Models\Umkm;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $setting = setting::first();

        $bumdesProducts = BumdesProduct::where('status', 'Tampil')
            ->where('tampil_beranda', true)
            ->orderBy('urutan')->limit(6)->get();

        $umkms = Umkm::where('status', 'Aktif')
            ->orderBy('tampil_beranda', 'desc')
            ->limit(3)
            ->get();

        return view('index', compact('setting', 'bumdesProducts', 'umkms'));
    }
}
