<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    public function index()
    {
        $guru = Guru::orderBy('nama_guru')->get();

        return view('guru.index', compact('guru'));
    }

    public function create()
    {
        return view('guru.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required|string|max:255|unique:gurus,nip',
            'nama_guru' => 'required|string|max:255',
            'mata_pelajaran' => 'required|string|max:255',
            'pendidikan_terakhir' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:gurus,email',
        ]);

        Guru::create($validated);

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function show(string $id)
    {

    }

    public function edit(string $id)
    {
        $guru = Guru::findOrFail($id);

        return view('guru.edit', compact('guru'));
    }

    public function update(Request $request, string $id)
    {
        $guru = Guru::findOrFail($id);
        $validated = $request->validate([
            'nip' => ['required', 'string', 'max:255', Rule::unique('gurus', 'nip')->ignore($guru->id)],
            'nama_guru' => 'required|string|max:255',
            'mata_pelajaran' => 'required|string|max:255',
            'pendidikan_terakhir' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('gurus', 'email')->ignore($guru->id)],
        ]);

        $guru->update($validated);

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $guru = Guru::findOrFail($id);
        $guru->delete();

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil dihapus.');
    }
}
