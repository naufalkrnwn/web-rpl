<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $berita = Berita::orderBy('created_at', 'desc')->get();
        return view('berita.index', ['berita' => $berita]); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('berita.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'judul_berita' => 'required|string|max:255',
            'isi' => 'required|string',
            'author' => 'required|string|max:255',
        ]);

        $slug = Str::slug($request->judul_berita, '-');

        // Check if the slug already exists
        $existingBerita = Berita::where('slug', $slug)->first();
        if ($existingBerita) {
            return redirect()->back()->withErrors(['judul_berita' => 'Judul berita sudah ada. Silakan gunakan judul lain.'])->withInput();
        }

        // Handle file upload
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');

            $filename = time() . '_' . $file->getClientOriginalName();

            $file->storeAs('images/berita', $filename, 'public');
        } else {
            return redirect()->back()
                ->withErrors(['foto' => 'Foto berita wajib diunggah.'])
                ->withInput();
        }
        // Create new Berita record
        Berita::create([
            'foto' => $filename,
            'judul_berita' => $request->judul_berita,
            'slug' => $slug,
            'isi' => $request->isi,
            'author' => $request->author,
        ]);

        return redirect()->route('berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $berita = Berita::where('slug', $id)->firstOrFail();
        return view('berita.show', ['berita' => $berita]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $berita = Berita::where('slug', $id)->firstOrFail();
        return view('berita.edit', ['berita' => $berita]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $request->validate([
        'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'judul_berita' => 'required|string|max:255',
        'isi' => 'required|string',
        'author' => 'required|string|max:255',
    ]);

    $berita = Berita::where('slug', $id)->firstOrFail();

    $data = [
        'judul_berita' => $request->judul_berita,
        'slug' => Str::slug($request->judul_berita),
        'isi' => $request->isi,
        'author' => $request->author,
    ];

    if ($request->hasFile('foto')) {

        // Hapus foto lama
        Storage::disk('public')->delete(
            'images/berita/' . $berita->foto
        );

        // Upload foto baru
        $foto = $request->file('foto');

        $filename = time() . '_' . $foto->getClientOriginalName();

        $foto->storeAs('images/berita', $filename, 'public');

        $data['foto'] = $filename;
    }

    $berita->update($data);

    return redirect()->route('berita.index')
        ->with('success', 'Berita berhasil diperbarui.');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    $berita = Berita::where('slug', $id)->firstOrFail();

    // Hapus foto dari storage
    Storage::disk('public')->delete(
        'images/berita/' . $berita->foto
    );

    // Hapus data berita
    $berita->delete();

    return redirect()->route('berita.index')
        ->with('success', 'Berita berhasil dihapus.');
}
}
