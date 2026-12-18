@extends('layouts.backend.main')

@section('konten')
    <div id="galeri" class="container-fluid pt-4 px-4">
        <div class="p-4 bg-white rounded shadow-sm">

            {{-- Notifikasi Success --}}
            @if (Session::has('success'))
                <div class="pt-3">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ Session::get('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                            aria-label="Close"></button>
                    </div>
                </div>
            @endif

            {{-- Notifikasi Error --}}
            @if (Session::has('error'))
                <div class="pt-3">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ Session::get('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                            aria-label="Close"></button>
                    </div>
                </div>
            @endif

            {{-- Validasi Error --}}
            @if ($errors->any())
                <div class="pt-3">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $data)
                                <li>{{ $data }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                            aria-label="Close"></button>
                    </div>
                </div>
            @endif

            <div class="card">
                <div class="card-body">

                    <center>
                        <h2>Data Galeri</h2>
                    </center>

                    <a href="{{ route('admin.galeri.create') }}"
                        class="btn btn-success mb-3 btn-sm">
                        Tambah Galeri
                    </a>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Judul Galeri</th>
                                    <th scope="col">Slug</th>
                                    <th scope="col">Deskripsi</th>
                                    <th scope="col">Narasumber</th>
                                    <th scope="col">Tanggal</th>
                                    <th scope="col">Jumlah Foto</th>
                                    <th scope="col">Foto</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($galeri as $data)
                                    <tr>
                                        <th scope="row">{{ $loop->iteration }}</th>

                                        <td>{{ $data->judul }}</td>

                                        <td>{{ $data->slug }}</td>

                                        <td>
                                            {{ Str::limit($data->deskripsi, 50) }}
                                        </td>

                                        <td>{{ $data->narasumber ?: '-' }}</td>

                                        <td>{{ $data->tanggal?->format('d-m-Y') ?? '-' }}</td>

                                        <td>
                                            <span class="badge bg-info">
                                                {{ $data->detail_galeri_count }} Foto
                                            </span>
                                        </td>

                                        <td>
                                            @if ($data->detailGaleri->isNotEmpty())
                                                <img src="{{ asset('storage/' . $data->detailGaleri->first()->foto) }}"
                                                    width="70" height="60"
                                                    style="object-fit: cover; border-radius: 5px;">
                                            @else
                                                <span class="text-muted">Tidak ada foto</span>
                                            @endif
                                        </td>

                                        <td>
                                            <a href="{{ route('admin.galeri.show', $data->id) }}"
                                                class="btn btn-info btn-sm mb-1">
                                                Detail
                                            </a>

                                            <a href="{{ route('admin.galeri.edit', $data->id) }}"
                                                class="btn btn-primary btn-sm mb-1">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.galeri.destroy', $data->id) }}"
                                                class="d-inline"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus galeri ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="btn btn-danger btn-sm mb-1">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            Belum ada data galeri.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-3">
                        {{ $galeri->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection