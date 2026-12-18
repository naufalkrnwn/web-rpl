<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PpdbInformation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PpdbController extends Controller
{
    public function index()
    {
        $ppdbInformations = PpdbInformation::latest()->paginate(10);

        return view('admin.ppdb.index', compact('ppdbInformations'));
    }

    public function create()
    {
        return view('admin.ppdb.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateInformation($request);
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('ppdb', 'public');
            if (!$posterPath) {
                return back()->withErrors(['poster' => 'Poster gagal diunggah.'])->withInput();
            }

            $validated['poster_path'] = $posterPath;
        }

        PpdbInformation::create($validated);

        return redirect()->route('admin.ppdb.index')
            ->with('success', 'Informasi PPDB berhasil ditambahkan.');
    }

    public function edit(PpdbInformation $ppdb)
    {
        return view('admin.ppdb.edit', compact('ppdb'));
    }

    public function update(Request $request, PpdbInformation $ppdb)
    {
        $validated = $this->validateInformation($request);
        $validated['is_published'] = $request->boolean('is_published');
        $oldPoster = $ppdb->poster_path;

        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('ppdb', 'public');
            if (!$posterPath) {
                return back()->withErrors(['poster' => 'Poster gagal diunggah.'])->withInput();
            }

            $validated['poster_path'] = $posterPath;
        }

        $ppdb->update($validated);

        if (isset($validated['poster_path']) && $oldPoster) {
            if (!Storage::disk('public')->delete($oldPoster)) {
                return redirect()->route('admin.ppdb.index')
                    ->with('error', 'Informasi berhasil diperbarui, tetapi poster lama gagal dihapus.');
            }
        }

        return redirect()->route('admin.ppdb.index')
            ->with('success', 'Informasi PPDB berhasil diperbarui.');
    }

    public function destroy(PpdbInformation $ppdb)
    {
        $poster = $ppdb->poster_path;
        $ppdb->delete();

        if ($poster && !Storage::disk('public')->delete($poster)) {
            return redirect()->route('admin.ppdb.index')
                ->with('error', 'Informasi PPDB terhapus, tetapi poster gagal dihapus.');
        }

        return redirect()->route('admin.ppdb.index')
            ->with('success', 'Informasi PPDB berhasil dihapus.');
    }

    private function validateInformation(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'academic_year' => ['required', 'string', 'max:20'],
            'description' => ['required', 'string', 'max:10000'],
            'registration_opens_at' => ['nullable', 'date'],
            'registration_closes_at' => [
                'nullable',
                'date',
                'after_or_equal:registration_opens_at',
            ],
            'requirements' => ['nullable', 'string', 'max:10000'],
            'admission_paths' => ['nullable', 'string', 'max:10000'],
            'procedure' => ['nullable', 'string', 'max:10000'],
            'registration_url' => ['nullable', 'url', 'max:2048'],
            'announcement_url' => ['nullable', 'url', 'max:2048'],
            'contact' => ['nullable', 'string', 'max:255'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_published' => ['sometimes', 'boolean'],
        ]);
    }
}
