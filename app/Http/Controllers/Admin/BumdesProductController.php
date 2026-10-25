<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BumdesProduct;
use App\Models\setting;
use App\Services\ImageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BumdesProductController extends Controller
{
    public function index(Request $request): View
    {
        $setting = setting::first();
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $products = BumdesProduct::query()
            ->when($search, fn ($q) => $q->where(fn ($q) => $q->where('nama', 'like', "%{$search}%")->orWhere('kategori', 'like', "%{$search}%")))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderBy('urutan')->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.bumdes-products', compact('setting', 'products', 'search', 'status'));
    }

    public function create(): View
    {
        return view('admin.bumdes-product-form', ['setting' => setting::first()]);
    }

    public function store(Request $request): RedirectResponse
    {
        BumdesProduct::create($this->validatedData($request));
        return redirect()->route('admin.bumdes-products.index')->with('success', 'Produk Bumdes berhasil ditambahkan.');
    }

    public function edit(BumdesProduct $product): View
    {
        return view('admin.bumdes-product-form', ['setting' => setting::first(), 'product' => $product]);
    }

    public function update(Request $request, BumdesProduct $product): RedirectResponse
    {
        $data = $this->validatedData($request, $product);
        $product->update($data);
        return redirect()->route('admin.bumdes-products.index')->with('success', 'Produk Bumdes berhasil diperbarui.');
    }

    public function destroy(BumdesProduct $product): RedirectResponse
    {
        if ($product->foto) Storage::disk('public')->delete($product->foto);
        $product->delete();
        return redirect()->route('admin.bumdes-products.index')->with('success', 'Produk Bumdes berhasil dihapus.');
    }

    private function validatedData(Request $request, ?BumdesProduct $product = null): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:255'],
            'harga' => ['required', 'numeric', 'min:0'],
            'satuan' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:Tampil,Draft,Stok Habis'],
            'urutan' => ['required', 'integer', 'min:1'],
            'tampil_beranda' => ['required', 'boolean'],
        ]);

        if ($request->hasFile('foto')) {
            if ($product?->foto) Storage::disk('public')->delete($product->foto);
            $data['foto'] = ImageService::uploadAndConvertToWebp($request->file('foto'), 'bumdes-products');
        }

        return $data;
    }
}
