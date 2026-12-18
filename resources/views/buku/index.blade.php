@extends('layouts.backend.main')

@section('konten')
    <div class="container-fluid pt-4 px-4">
        <div class="bg-light rounded p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="d-flex align-items-center justify-content-between mb-4">
                <h4 class="mb-0">Data Buku</h4>
                <a href="{{ route('buku.create') }}" class="btn btn-success">
                    <i class="fa fa-plus me-2"></i>Tambah Buku
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Cover</th>
                            <th scope="col">Judul</th>
                            <th scope="col">Tahun Terbit</th>
                            <th scope="col">Penulis</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($buku as $data)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>
                                    <img src="{{ asset('storage/' . $data->cover) }}" alt="Cover {{ $data->judul }}"
                                        class="rounded" style="width: 56px; height: 72px; object-fit: cover;">
                                </td>
                                <td>{{ $data->judul }}</td>
                                <td>{{ $data->tahun_terbit }}</td>
                                <td>{{ $data->penulis }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('buku.show', $data->id) }}" class="btn btn-info btn-sm">Detail</a>
                                    <a href="{{ route('buku.edit', $data->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                    <form action="{{ route('buku.destroy', $data->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Hapus buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data buku.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
