<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index(Request $request): View
    {
        $setting  = setting::first();
        $search   = $request->get('search', '');
        $kategori = $request->get('kategori', '');

        $agendas = Agenda::query()
            ->where('tampil_publik', true)
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q2) use ($search) {
                    $q2->where('judul', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%")
                        ->orWhere('penyelenggara', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->when($kategori, fn ($q) => $q->where('kategori', $kategori))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $kategoriList = Agenda::where('tampil_publik', true)
            ->whereNotNull('kategori')
            ->distinct()
            ->pluck('kategori');

        return view('agenda', compact('setting', 'agendas', 'search', 'kategori', 'kategoriList'));
    }
}
