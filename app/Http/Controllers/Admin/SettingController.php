<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = setting::firstOrCreate(['id' => 1], [
            'nama_desa' => 'Desa Marindal 2',
            'email' => 'halo@desamarindal2.id',
            'alamat' => 'Jl. Raya Marindal 2 No. 1, Medan',
            'deskripsi' => 'Portal resmi Unit Desa & UMKM Desa Marindal 2',
        ]);

        return view('admin.settings', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_desa' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $setting = setting::firstOrCreate(['id' => 1]);

        $setting->update([
            'nama_desa' => $request->nama_desa,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'deskripsi' => $request->deskripsi,
        ]);

        return back()->with('success', 'Data desa telah berhasil diperbarui.');
    }
}
