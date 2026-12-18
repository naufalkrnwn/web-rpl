<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::orderBy('judul')->get();

        return view('buku.index', ['buku' => $buku]);
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cover' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'judul' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1000|max:' . (date('Y') + 1),
            'penulis' => 'required|string|max:255',
        ]);

        $coverPath = $request->file('cover')->store('images/buku', 'public');
        if ($coverPath === false) {
            return back()->withErrors(['cover' => 'Cover buku gagal diunggah.'])->withInput();
        }

        $validated['cover'] = $coverPath;
        Buku::create($validated);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $buku = Buku::findOrFail($id);

        return view('buku.show', ['buku' => $buku]);
    }

    public function edit(string $id)
    {
        $buku = Buku::findOrFail($id);

        return view('buku.edit', ['buku' => $buku]);
    }

    public function update(Request $request, string $id)
    {
        $buku = Buku::findOrFail($id);
        $validated = $request->validate([
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'judul' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1000|max:' . (date('Y') + 1),
            'penulis' => 'required|string|max:255',
        ]);

        $oldCoverPath = $buku->cover;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('images/buku', 'public');
            if ($coverPath === false) {
                return back()->withErrors(['cover' => 'Cover buku gagal diunggah.'])->withInput();
            }

            $validated['cover'] = $coverPath;
        }

        $buku->update($validated);

        if (isset($validated['cover']) && !Storage::disk('public')->delete($oldCoverPath)) {
            return redirect()->route('buku.index')
                ->with('error', 'Buku berhasil diperbarui, tetapi cover lama gagal dihapus.');
        }

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);
        $coverPath = $buku->cover;
        $buku->delete();

        if (!Storage::disk('public')->delete($coverPath)) {
            return redirect()->route('buku.index')
                ->with('error', 'Data buku berhasil dihapus, tetapi file cover gagal dihapus.');
        }

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }
}
