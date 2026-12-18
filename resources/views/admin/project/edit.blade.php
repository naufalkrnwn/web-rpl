@extends('layouts.backend.main')

@section('title', 'Edit Project')

@section('konten')
<main class="admin-page">
    <div class="page-heading">
        <div>
            <h1>Edit Project</h1>
            <p>Perbarui informasi dan gambar project yang sudah tersimpan.</p>
        </div>
        <a href="{{ route('admin.project.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    @include('layouts.notifikasi')
    @include('admin.project._form', ['project' => $project])
</main>
@endsection
