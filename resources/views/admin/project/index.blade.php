@extends('layouts.backend.main')

@section('title', 'Project')

@section('konten')
<main class="admin-page">
    <div class="page-heading">
        <div><h1>Data Project</h1><p>Kelola project karya siswa RPL/PPLG.</p></div>
        <a href="{{ route('admin.project.create') }}" class="btn btn-admin-primary"><i class="fas fa-plus me-2"></i>Tambah Project</a>
    </div>
    @include('layouts.notifikasi')
    <div class="admin-card">
        <div class="table-responsive">
            <table class="table table-admin">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Gambar</th>
                                    <th>Judul Project</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th>Tanggal Project</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($project as $data)
                                    <tr>
                                        <th>{{ $loop->iteration }}</th>

                                        <td>
                                            <img src="{{ asset('storage/' . $data->gambar) }}"
                                                width="80" height="60"
                                                style="object-fit: cover; border-radius: 5px;">
                                        </td>

                                        <td>{{ $data->judul }}</td>

                                        <td>{{ $data->kategori ?? '-' }}</td>

                                        <td>{{ $data->lokasi ?? '-' }}</td>

                                        <td>
                                            {{ $data->tanggal_project
                                                ? \Carbon\Carbon::parse($data->tanggal_project)->format('d-m-Y')
                                                : '-' }}
                                        </td>

                                        <td>
                                            <a href="{{ route('admin.project.show', $data->id) }}" class="btn btn-sm btn-outline-secondary" title="Detail"><i class="fas fa-eye"></i></a>
                                            <a href="{{ route('admin.project.edit', $data->id) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="fas fa-edit"></i></a>

                                            <form action="{{ route('admin.project.destroy', $data->id) }}"
                                                class="d-inline confirm-delete"
                                                data-message="Project ini beserta gambarnya akan dihapus."
                                                method="POST"
                                                >

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7"><div class="empty-state"><i class="fas fa-folder-open"></i>Belum ada data project.</div></td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="p-3">
                        {{ $project->links() }}
                    </div>
    </div>
</main>
@endsection