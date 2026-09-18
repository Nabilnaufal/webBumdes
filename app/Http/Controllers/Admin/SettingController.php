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
            'nama_desa' => 'Bumdes Marindal 2',
            'email' => 'halo@desamarindal2.id',
            'alamat' => 'Jl. Raya Marindal 2 No. 1, Medan',
            'deskripsi' => 'Portal resmi Bumdes Marindal 2 dan UMKM lokal.',
        ]);

        return view('admin.settings', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_desa' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tiktok_url' => ['nullable', 'url', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'tiktok_username' => ['nullable', 'string', 'max:100'],
            'facebook_username' => ['nullable', 'string', 'max:100'],
            'instagram_username' => ['nullable', 'string', 'max:100'],
        ]);

        $setting = setting::firstOrCreate(['id' => 1]);

        $data = [
            'nama_desa' => $request->nama_desa,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'alamat' => $request->alamat,
            'deskripsi' => $request->deskripsi,
            'tiktok_url' => $request->tiktok_url,
            'facebook_url' => $request->facebook_url,
            'instagram_url' => $request->instagram_url,
            'tiktok_username' => $request->tiktok_username,
            'facebook_username' => $request->facebook_username,
            'instagram_username' => $request->instagram_username,
        ];
        if ($request->hasFile('logo')) {
            if ($setting->logo) \Illuminate\Support\Facades\Storage::disk('public')->delete($setting->logo);
            $data['logo'] = \App\Services\ImageService::uploadAndConvertToWebp($request->file('logo'), 'branding');
        }
        $setting->update($data);

        return back()->with('success', 'Data desa telah berhasil diperbarui.');
    }
}
