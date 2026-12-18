<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class GaleriController extends Controller
{
    public function index()
    {
        $galeri = Galeri::withCount('detailGaleri')
            ->latest()
            ->paginate(10);

        return view('admin.galeri.index', compact('galeri'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'narasumber' => 'nullable|string|max:255',
            'tanggal' => 'nullable|date',
            'foto.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'foto' => 'required|array|min:1',
        ]);

        $galeri = Galeri::create([
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul) . '-' . Str::lower(Str::random(6)),
            'deskripsi' => $request->deskripsi,
            'narasumber' => $request->narasumber,
            'tanggal' => $request->tanggal,
        ]);

        foreach ($request->file('foto') as $foto) {
            $path = $foto->store('galeri', 'public');

            $galeri->detailGaleri()->create([
                'foto' => $path,
            ]);
        }

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Galeri berhasil ditambahkan!');
    }

    public function show(Galeri $galeri)
    {
        $galeri->load('detailGaleri');

        return view('admin.galeri.show', compact('galeri'));
    }

    public function edit(Galeri $galeri)
    {
        $galeri->load('detailGaleri');

        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'narasumber' => 'nullable|string|max:255',
            'tanggal' => 'nullable|date',
            'foto' => 'sometimes|array',
            'foto.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hapus_foto' => 'sometimes|array',
            'hapus_foto.*' => [
                'integer',
                'distinct',
                Rule::exists('detail_galeri', 'id')->where('galeri_id', $galeri->id),
            ],
        ]);

        $galeri->update([
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul) . '-' . Str::lower(Str::random(6)),
            'deskripsi' => $request->deskripsi,
            'narasumber' => $request->narasumber,
            'tanggal' => $request->tanggal,
        ]);

        $fotoUntukDihapus = $galeri->detailGaleri()
            ->whereIn('id', $validated['hapus_foto'] ?? [])
            ->get();

        foreach ($fotoUntukDihapus as $foto) {
            $disk = Storage::disk('public');

            if ($disk->exists($foto->foto) && !$disk->delete($foto->foto)) {
                return redirect()->route('admin.galeri.edit', $galeri->id)
                    ->with('error', 'Perubahan galeri tersimpan, tetapi foto gagal dihapus.')
                    ->withInput();
            }

            $foto->delete();
        }

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $foto) {
                $path = $foto->store('galeri', 'public');

                $galeri->detailGaleri()->create([
                    'foto' => $path,
                ]);
            }
        }

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Galeri berhasil diperbarui!');
    }

    public function destroy(Galeri $galeri)
    {
        foreach ($galeri->detailGaleri as $detail) {
            Storage::disk('public')->delete($detail->foto);
        }

        $galeri->delete();

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Galeri berhasil dihapus!');
    }
}