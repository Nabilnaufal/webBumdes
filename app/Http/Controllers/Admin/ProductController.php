<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\setting;
use App\Models\Umkm;
use App\Services\ImageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function create(Umkm $umkm): View
    {
        $setting = setting::first();

        return view('admin.product-form', compact('setting', 'umkm'));
    }

    public function store(Request $request, Umkm $umkm): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = ImageService::uploadAndConvertToWebp($request->file('foto'), 'products');
        }

        $umkm->products()->create($data);

        return redirect()->route('admin.umkm.show', $umkm)->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Umkm $umkm, Product $product): View
    {
        $setting = setting::first();

        return view('admin.product-form', compact('setting', 'umkm', 'product'));
    }

    public function update(Request $request, Umkm $umkm, Product $product): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('foto')) {
            if ($product->foto) {
                Storage::disk('public')->delete($product->foto);
            }

            $data['foto'] = ImageService::uploadAndConvertToWebp($request->file('foto'), 'products');
        }

        $product->update($data);

        return redirect()->route('admin.umkm.show', $umkm)->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Umkm $umkm, Product $product): RedirectResponse
    {
        if ($product->foto) {
            Storage::disk('public')->delete($product->foto);
        }

        $product->delete();

        return redirect()->route('admin.umkm.show', $umkm)->with('success', 'Produk berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nama'           => ['required', 'string', 'max:255'],
            'kategori'       => ['nullable', 'string', 'max:255'],
            'harga'          => ['required', 'numeric', 'min:0'],
            'satuan'         => ['nullable', 'string', 'max:255'],
            'deskripsi'      => ['nullable', 'string'],
            'foto'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status'         => ['required', 'in:Tampil,Draft,Stok Habis'],
            'urutan'         => ['required', 'integer', 'min:1'],
            'tampil_beranda' => ['required', 'boolean'],
        ]);
    }
}
