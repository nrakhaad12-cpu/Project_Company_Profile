<?php

namespace App\Http\Controllers;

use App\Models\Startup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminStartupController extends Controller
{
    public function index()
    {
        $startups = Startup::orderBy('nama')->get();

        return view('admin.startups.index', compact('startups'));
    }

    public function create()
    {
        return view('admin.startups.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string|max:255',
            'kota' => 'required|string|max:255',
            'website' => 'nullable|url|max:255',
            'email' => 'nullable|email|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['slug'] = $this->buatSlugUnik($validated['nama']);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        Startup::create($validated);

        return redirect()
            ->route('admin.startups.index')
            ->with('success', 'Data startup berhasil ditambahkan.');
    }

    public function edit(Startup $startup)
    {
        return view('admin.startups.edit', compact('startup'));
    }

    public function update(Request $request, Startup $startup)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string|max:255',
            'kota' => 'required|string|max:255',
            'website' => 'nullable|url|max:255',
            'email' => 'nullable|email|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['slug'] = $this->buatSlugUnik($validated['nama'], $startup->id);

        if ($request->hasFile('logo')) {
            if ($startup->logo) {
                Storage::disk('public')->delete($startup->logo);
            }

            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $startup->update($validated);

        return redirect()
            ->route('admin.startups.index')
            ->with('success', 'Data startup berhasil diperbarui.');
    }

    public function destroy(Startup $startup)
    {
        if ($startup->logo) {
            Storage::disk('public')->delete($startup->logo);
        }

        $startup->delete();

        return redirect()
            ->route('admin.startups.index')
            ->with('success', 'Data startup berhasil dihapus.');
    }

    private function buatSlugUnik(string $nama, ?int $kecualiId = null): string
    {
        $slugDasar = Str::slug($nama);
        $slug = $slugDasar;
        $nomor = 1;

        while (
            Startup::where('slug', $slug)
                ->when(
                    $kecualiId,
                    fn ($query) => $query->where('id', '!=', $kecualiId)
                )
                ->exists()
        ) {
            $slug = $slugDasar . '-' . $nomor;
            $nomor++;
        }

        return $slug;
    }
}