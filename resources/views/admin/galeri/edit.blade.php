@extends('layouts.backend.main')

@section('konten')
    <div id="galeri" class="container-fluid pt-4 px-4">
        <div class="p-4 bg-white rounded shadow-sm">
            @if (Session::has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ Session::get('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (Session::has('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ Session::get('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h2 class="mb-0">Edit Galeri</h2>
                    </div>

                    <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Galeri</label>
                            <input id="judul" type="text" name="judul" class="form-control"
                                value="{{ old('judul', $galeri->judul) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="narasumber" class="form-label">Narasumber</label>
                            <input id="narasumber" type="text" name="narasumber" class="form-control"
                                value="{{ old('narasumber', $galeri->narasumber) }}">
                        </div>

                        <div class="mb-3">
                            <label for="tanggal" class="form-label">Tanggal Kegiatan</label>
                            <input id="tanggal" type="date" name="tanggal" class="form-control"
                                value="{{ old('tanggal', $galeri->tanggal?->format('Y-m-d')) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto Saat Ini</label>
                            <div class="row">
                                @forelse ($galeri->detailGaleri as $foto)
                                    <div class="col-sm-6 col-md-3 mb-3">
                                        <img src="{{ asset('storage/' . $foto->foto) }}" alt="Foto {{ $galeri->judul }}"
                                            class="img-fluid rounded"
                                            style="height: 150px; width: 100%; object-fit: cover;">
                                        <div class="form-check mt-2">
                                            <input id="hapus-foto-{{ $foto->id }}" type="checkbox" name="hapus_foto[]"
                                                value="{{ $foto->id }}" class="form-check-input">
                                            <label for="hapus-foto-{{ $foto->id }}" class="form-check-label">
                                                Hapus foto ini
                                            </label>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <span class="text-muted">Belum ada foto.</span>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="foto" class="form-label">Tambah Foto Baru</label>
                            <input id="foto" type="file" name="foto[]" class="form-control" multiple
                                accept="image/*">
                        </div>

                        <button type="submit" class="btn btn-success">Update Galeri</button>
                        <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
