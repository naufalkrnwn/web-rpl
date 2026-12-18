@extends('layouts.backend.main')

@section('title', 'Informasi PPDB')

@section('konten')
<main class="admin-page">
    <div class="page-heading">
        <div>
            <h1>Informasi PPDB</h1>
            <p>Kelola informasi penerimaan dan status publikasinya.</p>
        </div>
        <a href="{{ route('admin.ppdb.create') }}" class="btn btn-admin-primary">
            <i class="fas fa-plus me-2"></i>Tambah Informasi
        </a>
    </div>

    @include('layouts.notifikasi')

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table table-admin">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Tahun Ajaran</th>
                        <th>Jadwal Pendaftaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ppdbInformations as $ppdb)
                        <tr>
                            <td>
                                <strong>{{ $ppdb->title }}</strong>
                                @if ($ppdb->poster_path)
                                    <small class="d-block text-muted">Poster tersedia</small>
                                @endif
                            </td>
                            <td>{{ $ppdb->academic_year }}</td>
                            <td>
                                @if ($ppdb->registration_opens_at || $ppdb->registration_closes_at)
                                    {{ $ppdb->registration_opens_at?->format('d-m-Y') ?? 'Belum ditentukan' }}
                                    &ndash;
                                    {{ $ppdb->registration_closes_at?->format('d-m-Y') ?? 'Belum ditentukan' }}
                                @else
                                    <span class="text-muted">Belum diisi</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $ppdb->is_published ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $ppdb->is_published ? 'Dipublikasikan' : 'Draft' }}
                                </span>
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.ppdb.edit', $ppdb) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.ppdb.destroy', $ppdb) }}" method="POST"
                                    class="d-inline confirm-delete" data-message="Informasi PPDB ini akan dihapus permanen.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="fas fa-calendar-alt"></i>
                                    Belum ada informasi PPDB. Tambahkan informasi untuk mulai mengelolanya.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $ppdbInformations->links() }}</div>
    </div>
</main>
@endsection
