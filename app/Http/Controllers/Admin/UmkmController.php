<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\setting;
use App\Models\Umkm;
use App\Services\ImageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UmkmController extends Controller
{
    public function index(Request $request): View
    {
        $setting = setting::first();
        $search  = $request->get('search', '');
        $status  = $request->get('status', '');

        $umkms = Umkm::query()
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q2) use ($search) {
                    $q2->where('nama', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('pemilik', 'like', "%{$search}%");
                });
            })
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.umkm', compact('setting', 'umkms', 'search', 'status'));
    }

    public function create(): View
    {
        $setting = setting::first();

        return view('admin.umkm-create', compact('setting'));
    }

    public function show(Umkm $umkm): View
    {
        $setting = setting::first();
        $umkm->loadCount('products');
        $products = $umkm->products()
            ->latest()
            ->paginate(10, ['*'], 'products_page')
            ->withQueryString();

        return view('admin.umkm-detail', compact('setting', 'umkm', 'products'));
    }

    public function edit(Umkm $umkm): View
    {
        $setting = setting::first();

        return view('admin.umkm-create', compact('setting', 'umkm'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = ImageService::uploadAndConvertToWebp($request->file('foto'), 'umkm');
        }

        Umkm::create($data);

        return redirect()->route('admin.umkm.index')->with('success', 'UMKM berhasil ditambahkan.');
    }

    public function update(Request $request, Umkm $umkm): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('foto')) {
            if ($umkm->foto) {
                Storage::disk('public')->delete($umkm->foto);
            }

            $data['foto'] = ImageService::uploadAndConvertToWebp($request->file('foto'), 'umkm');
        }

        $umkm->update($data);

        return redirect()->route('admin.umkm.index')->with('success', 'UMKM berhasil diperbarui.');
    }

    public function destroy(Umkm $umkm): RedirectResponse
    {
        if ($umkm->foto) {
            Storage::disk('public')->delete($umkm->foto);
        }

        $umkm->delete();

        return redirect()->route('admin.umkm.index')->with('success', 'UMKM berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nama'      => ['required', 'string', 'max:255'],
            'kategori'  => ['nullable', 'string', 'max:255'],
            'pemilik'   => ['nullable', 'string', 'max:255'],
            'kontak'    => ['nullable', 'string', 'max:255'],
            'alamat'    => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'foto'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status'    => ['required', 'in:Aktif,Draft,Non-Aktif'],
        ]);
    }
}
