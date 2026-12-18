@extends('layouts.backend.main')

@section('konten')
    <div class="container-fluid pt-4 px-4">
        <div class="card mx-auto" style="max-width: 760px;">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="{{ asset('storage/' . $buku->cover) }}" alt="Cover {{ $buku->judul }}"
                        class="img-fluid rounded-start h-100" style="object-fit: cover; min-height: 280px;">
                </div>
                <div class="col-md-8">
                    <div class="card-body p-4">
                        <h4 class="card-title">{{ $buku->judul }}</h4>
                        <p class="mb-2"><strong>Penulis:</strong> {{ $buku->penulis }}</p>
                        <p class="mb-4"><strong>Tahun terbit:</strong> {{ $buku->tahun_terbit }}</p>
                        <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-primary">Edit</a>
                        <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
