@extends('layouts.backend.main')

@section('title', 'Edit Informasi PPDB')

@section('konten')
<main class="admin-page">
    <div class="page-heading">
        <div>
            <h1>Edit Informasi PPDB</h1>
            <p>Perbarui informasi pendaftaran dan status publikasi.</p>
        </div>
    </div>
    @include('layouts.notifikasi')
    <div class="admin-card admin-form-card">
        <div class="card border-0">
            <div class="card-body p-4">
                <form action="{{ route('admin.ppdb.update', $ppdb) }}" method="POST" enctype="multipart/form-data" data-submit-loading>
                    @csrf
                    @method('PATCH')
                    @include('admin.ppdb._form')
                </form>
            </div>
        </div>
    </div>
</main>
@endsection
