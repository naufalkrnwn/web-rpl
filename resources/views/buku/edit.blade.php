@extends('layouts.backend.main')

@section('konten')
    <div class="container-fluid pt-4 px-4">
        <div class="bg-light rounded p-4">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h4 class="mb-0">Edit Buku</h4>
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

            <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="mb-3">
                    <label class="form-label d-block">Cover Saat Ini</label>
                    <img src="{{ asset('storage/' . $buku->cover) }}" alt="Cover {{ $buku->judul }}"
                        class="rounded mb-2" style="width: 90px; height: 120px; object-fit: cover;">
                    <input type="file" id="cover" name="cover" class="form-control" accept="image/*">
                    <div class="form-text">Kosongkan jika tidak ingin mengganti cover. Maksimal 2 MB.</div>
                </div>
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Buku</label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul', $buku->judul) }}"
                        class="form-control" maxlength="255" required>
                </div>
                <div class="mb-3">
                    <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                    <input type="number" id="tahun_terbit" name="tahun_terbit"
                        value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" class="form-control"
                        min="1000" max="{{ date('Y') + 1 }}" required>
                </div>
                <div class="mb-3">
                    <label for="penulis" class="form-label">Penulis</label>
                    <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $buku->penulis) }}"
                        class="form-control" maxlength="255" required>
                </div>
                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
            </form>
        </div>
    </div>
@endsection
