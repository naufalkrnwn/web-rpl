@extends('layouts.backend.main')

@section('konten')
    <div class="container-fluid pt-4 px-4">
        <div class="bg-light rounded p-4">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h4 class="mb-0">Tambah Buku</h4>
                <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="cover" class="form-label">Cover Buku</label>
                    <input type="file" id="cover" name="cover" class="form-control" accept="image/*" required>
                    <div class="form-text">Format JPG, PNG, GIF, atau WEBP; maksimal 2 MB.</div>
                </div>
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Buku</label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul') }}"
                        class="form-control" maxlength="255" required>
                </div>
                <div class="mb-3">
                    <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                    <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit') }}"
                        class="form-control" min="1000" max="{{ date('Y') + 1 }}" required>
                </div>
                <div class="mb-3">
                    <label for="penulis" class="form-label">Penulis</label>
                    <input type="text" id="penulis" name="penulis" value="{{ old('penulis') }}"
                        class="form-control" maxlength="255" required>
                </div>
                <button type="submit" class="btn btn-success">Simpan Buku</button>
            </form>
        </div>
    </div>
@endsection
