<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\setting;
use App\Models\UnitDesa;
use App\Services\ImageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UnitDesaController extends Controller
{
    public function index(Request $request): View
    {
        $setting = setting::first();
        $search  = $request->get('search', '');
        $status  = $request->get('status', '');

        $units = UnitDesa::query()
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q2) use ($search) {
                    $q2->where('nama', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('penanggung_jawab', 'like', "%{$search}%");
                });
            })
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();

        return view('admin.units', compact('setting', 'units', 'search', 'status'));
    }

    public function create(): View
    {
        $setting = setting::first();

        return view('admin.units-form', compact('setting'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = ImageService::uploadAndConvertToWebp($request->file('foto'), 'unit-desa');
        }

        UnitDesa::create($data);

        return redirect()->route('admin.units.index')->with('success', 'Unit desa berhasil ditambahkan.');
    }

    public function edit(UnitDesa $unit): View
    {
        $setting = setting::first();

        return view('admin.units-form', compact('setting', 'unit'));
    }

    public function update(Request $request, UnitDesa $unit): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('foto')) {
            if ($unit->foto) {
                Storage::disk('public')->delete($unit->foto);
            }

            $data['foto'] = ImageService::uploadAndConvertToWebp($request->file('foto'), 'unit-desa');
        }

        $unit->update($data);

        return redirect()->route('admin.units.index')->with('success', 'Unit desa berhasil diperbarui.');
    }

    public function destroy(UnitDesa $unit): RedirectResponse
    {
        if ($unit->foto) {
            Storage::disk('public')->delete($unit->foto);
        }

        $unit->delete();

        return redirect()->route('admin.units.index')->with('success', 'Unit desa berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nama'             => ['required', 'string', 'max:255'],
            'penanggung_jawab' => ['nullable', 'string', 'max:255'],
            'kategori'         => ['nullable', 'string', 'max:255'],
            'kontak'           => ['nullable', 'string', 'max:255'],
            'foto'             => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'deskripsi'        => ['nullable', 'string'],
            'program_kerja'    => ['nullable', 'string'],
            'status'           => ['required', 'in:Aktif,Draft,Arsip'],
            'urutan'           => ['required', 'integer', 'min:0'],
        ]);
    }
}
