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
                        <h2 class="mb-0">Tambah Galeri</h2>
                    </div>

                    <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Galeri</label>
                            <input id="judul" type="text" name="judul" class="form-control"
                                value="{{ old('judul') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4">{{ old('deskripsi') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="narasumber" class="form-label">Narasumber</label>
                            <input id="narasumber" type="text" name="narasumber" class="form-control"
                                value="{{ old('narasumber') }}">
                        </div>

                        <div class="mb-3">
                            <label for="tanggal" class="form-label">Tanggal Kegiatan</label>
                            <input id="tanggal" type="date" name="tanggal" class="form-control"
                                value="{{ old('tanggal') }}">
                        </div>

                        <div class="mb-4">
                            <label for="foto" class="form-label">Upload Foto (Bisa lebih dari satu)</label>
                            <input id="foto" type="file" name="foto[]" class="form-control"
                                multiple accept="image/*" required>
                        </div>

                        <button type="submit" class="btn btn-success">Simpan Galeri</button>
                        <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
