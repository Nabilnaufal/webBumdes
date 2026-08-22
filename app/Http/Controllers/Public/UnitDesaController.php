<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\setting;
use App\Models\UnitDesa;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class UnitDesaController extends Controller
{
    public function index(Request $request): View
    {
        $setting = setting::first();
        $search  = $request->get('search', '');

        $units = UnitDesa::query()
            ->where('status', 'Aktif')
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q2) use ($search) {
                    $q2->where('nama', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('penanggung_jawab', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();

        return view('units', compact('setting', 'units', 'search'));
    }

    public function show(UnitDesa $unit): View
    {
        if ($unit->status !== 'Aktif') {
            abort(404);
        }

        $setting = setting::first();

        return view('unit-detail', compact('setting', 'unit'));
    }
}
