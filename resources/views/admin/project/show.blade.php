@extends('layouts.backend.main')

@section('konten')
    <div class="container-fluid pt-4 px-4">
        <div class="p-4 bg-white rounded shadow-sm">

            <div class="card">
                <div class="card-body">

                    <h3 class="mb-4">Detail Project</h3>

                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $project->gambar) }}"
                            class="img-fluid rounded"
                            style="max-height: 350px; width: 100%; object-fit: cover;">
                    </div>

                    <table class="table table-bordered">
                        <tr>
                            <th width="200">Judul Project</th>
                            <td>{{ $project->judul }}</td>
                        </tr>

                        <tr>
                            <th>Slug</th>
                            <td>{{ $project->slug }}</td>
                        </tr>

                        <tr>
                            <th>Kategori</th>
                            <td>{{ $project->kategori ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Deskripsi</th>
                            <td>{{ $project->deskripsi }}</td>
                        </tr>

                        <tr>
                            <th>Lokasi</th>
                            <td>{{ $project->lokasi ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Tanggal Project</th>
                            <td>{{ $project->tanggal_project ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Link Project</th>
                            <td>
                                @if ($project->link_project)
                                    <a href="{{ $project->link_project }}" target="_blank" rel="noopener noreferrer">
                                        Lihat Project
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    </table>

                    <a href="{{ route('admin.project.edit', $project->id) }}"
                        class="btn btn-primary">
                        Edit Project
                    </a>

                    <a href="{{ route('admin.project.index') }}"
                        class="btn btn-secondary">
                        Kembali
                    </a>

                </div>
            </div>

        </div>
    </div>
@endsection