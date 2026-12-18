@extends('layouts.backend.main')
@section('konten')
    <div class="container-fluid pt-4 px-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h4 class="mb-0">Daftar Berita</h4>
            <a href="{{ route('berita.create') }}" class="btn btn-success">
                <i class="fa fa-plus me-2"></i>Tambah Berita
            </a>
        </div>
        <div class="row g-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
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
        <div class="row">
            @foreach ($berita as $data)
                <div class="col-md-4">
                    <div class="card">
                        <img src="{{ asset('storage/images/berita/' . $data->foto) }}"
     class="card-img-top"
     alt="Foto Berita"
     style="width: 100%; height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title">{{ Str::substr($data->judul_berita, 0, 20) }}...</h5>
                            <p>Dibuat Oleh :{{ $data->author }}</p>
                            <p class="card-text">{{ Str::substr($data->isi, 0, 100) }}...</p>
                            <a href="{{ route('berita.show', $data->slug) }}" class="btn btn-primary">Selengkapnya</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection