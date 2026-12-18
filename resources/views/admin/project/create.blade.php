@extends('layouts.backend.main')

@section('title', 'Tambah Project')

@section('konten')
<main class="admin-page">
    <div class="page-heading">
        <div>
            <h1>Tambah Project</h1>
            <p>Lengkapi informasi karya yang akan ditampilkan di website.</p>
        </div>
        <a href="{{ route('admin.project.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    @include('layouts.notifikasi')
    @include('admin.project._form')
</main>
@endsection
