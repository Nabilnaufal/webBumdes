<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\setting;
use App\Models\UnitDesa;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UnitDesaController extends Controller
{
    public function index(): View
    {
        $setting = setting::first();
        $units = UnitDesa::query()
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();

        return view('admin.units', compact('setting', 'units'));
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
            $data['foto'] = $request->file('foto')->store('unit-desa', 'public');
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

            $data['foto'] = $request->file('foto')->store('unit-desa', 'public');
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
            'nama' => ['required', 'string', 'max:255'],
            'penanggung_jawab' => ['nullable', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:255'],
            'kontak' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'deskripsi' => ['nullable', 'string'],
            'program_kerja' => ['nullable', 'string'],
            'status' => ['required', 'in:Aktif,Draft,Arsip'],
            'urutan' => ['required', 'integer', 'min:0'],
        ]);
    }
}

