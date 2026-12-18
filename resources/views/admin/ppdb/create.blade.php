@extends('layouts.backend.main')

@section('title', 'Tambah Informasi PPDB')

@section('konten')
<main class="admin-page">
    <div class="page-heading">
        <div>
            <h1>Tambah Informasi PPDB</h1>
            <p>Isi informasi resmi pendaftaran. Informasi hanya tampil setelah dipublikasikan.</p>
        </div>
    </div>
    @include('layouts.notifikasi')
    <div class="admin-card admin-form-card">
        <div class="card border-0">
            <div class="card-body p-4">
                <form action="{{ route('admin.ppdb.store') }}" method="POST" enctype="multipart/form-data" data-submit-loading>
                    @csrf
                    @include('admin.ppdb._form')
                </form>
            </div>
        </div>
    </div>
</main>
@endsection
