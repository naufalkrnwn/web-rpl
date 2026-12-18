<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        $project = Project::latest()->paginate(10);

        return view('admin.project.index', compact('project'));
    }

    public function create()
    {
        return view('admin.project.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'kategori' => 'nullable|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'nullable|string|max:255',
            'tanggal_project' => 'nullable|date',
            'link_project' => 'nullable|url|max:255',
        ]);

        $gambar = $request->file('gambar')
            ->store('project', 'public');

        Project::create([
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul) . '-' . Str::lower(Str::random(6)),
            'gambar' => $gambar,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'tanggal_project' => $request->tanggal_project,
            'link_project' => $request->link_project,
        ]);

        return redirect()->route('admin.project.index')
            ->with('success', 'Project berhasil ditambahkan!');
    }

    public function show(Project $project)
    {
        return view('admin.project.show', compact('project'));
    }

    public function edit(Project $project)
    {
        return view('admin.project.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'kategori' => 'nullable|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'nullable|string|max:255',
            'tanggal_project' => 'nullable|date',
            'link_project' => 'nullable|url|max:255',
        ]);

        $data = [
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'tanggal_project' => $request->tanggal_project,
            'link_project' => $request->link_project,
        ];

        if ($project->judul !== $request->judul) {
            $data['slug'] = Str::slug($request->judul)
                . '-' . Str::lower(Str::random(6));
        }

        if ($request->hasFile('gambar')) {
            $gambarLama = $project->gambar;

            $data['gambar'] = $request->file('gambar')
                ->store('project', 'public');

            $project->update($data);

            Storage::disk('public')->delete($gambarLama);
        } else {
            $project->update($data);
        }

        return redirect()->route('admin.project.index')
            ->with('success', 'Project berhasil diperbarui!');
    }

    public function destroy(Project $project)
    {
        Storage::disk('public')->delete($project->gambar);

        $project->delete();

        return redirect()->route('admin.project.index')
            ->with('success', 'Project berhasil dihapus!');
    }
}