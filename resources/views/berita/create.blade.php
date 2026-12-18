@extends('layouts.admin')
@section('konten')
    <div class="container mt-5">
        <h2>Buat Berita Baru</h2>
        <form action="{{ route('berita.store') }}" method="POST" enctype="multipart/form-data">
            @method('POST')
            @csrf
            <div class="mb-3">
                <label for="image" class="form-label">Foto</label>
                <input class="form-control" type="file" id="image" name="foto">
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">Judul Berita</label>
                <input type="text" class="form-control" id="title" name="judul_berita" placeholder="Judul Berita">
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Isi Berita</label>
                <textarea class="form-control" id="description" name="isi" rows="3" placeholder="Tulisakan Isi Berita"></textarea>
            </div>
            <div class="mb-3">
                <label for="author" class="form-label">Author</label>
                <input type="text" class="form-control" id="author" name="author" placeholder="Author">
            </div>
            <a href="{{ route('berita.index') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-success">Create</button>
        </form>
    </div>
@endsection