<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\setting;
use App\Services\ImageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AgendaController extends Controller
{
    public function index(Request $request): View
    {
        $setting = setting::first();
        $search  = $request->get('search', '');

        $agendas = Agenda::query()
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q2) use ($search) {
                    $q2->where('judul', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('admin.agenda', compact('setting', 'agendas', 'search'));
    }

    public function create(): View
    {
        return view('admin.agenda-form', ['setting' => setting::first()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = ImageService::uploadAndConvertToWebp($request->file('foto'), 'agenda');
        }

        Agenda::create($data);

        return redirect()->route('admin.agenda.index')->with('success', 'Berita Bumdes berhasil ditambahkan.');
    }

    public function edit(Agenda $agenda): View
    {
        return view('admin.agenda-form', ['setting' => setting::first(), 'agenda' => $agenda]);
    }

    public function update(Request $request, Agenda $agenda): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('foto')) {
            if ($agenda->foto) {
                Storage::disk('public')->delete($agenda->foto);
            }

            $data['foto'] = ImageService::uploadAndConvertToWebp($request->file('foto'), 'agenda');
        }

        $agenda->update($data);

        return redirect()->route('admin.agenda.index')->with('success', 'Berita Bumdes berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda): RedirectResponse
    {
        if ($agenda->foto) {
            Storage::disk('public')->delete($agenda->foto);
        }

        $agenda->delete();

        return redirect()->route('admin.agenda.index')->with('success', 'Berita Bumdes berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'judul'     => ['required', 'string', 'max:255'],
            'foto'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'deskripsi' => ['required', 'string'],
        ]);
    }
}
