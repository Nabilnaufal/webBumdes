<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = setting::first();

        return view('admin.settings', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = setting::first();

        $setting->update([
            'nama_desa' => $request->nama_desa,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'deskripsi' => $request->deskripsi,
        ]);

        return back()->with('success', 'Data desa telah berhasil diperbarui.');
    }
}
