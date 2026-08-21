<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\setting;
use App\Models\UnitDesa;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UnitDesaController extends Controller
{
    public function index(): View
    {
        $setting = setting::first();
        $units = UnitDesa::query()
            ->where('status', 'Aktif')
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();

        return view('units', compact('setting', 'units'));
    }

    public function show(UnitDesa $unit): View
    {
        if ($unit->status !== 'Aktif') {
            throw new NotFoundHttpException();
        }

        $setting = setting::first();

        return view('unit-detail', compact('setting', 'unit'));
    }
}

