@extends('layouts.admin')
@section('konten')
    <div class="container mt-5">
        <h2>Edit Berita</h2>
        <form action="{{ route('berita.update', $berita->slug) }}" method="POST" enctype="multipart/form-data">
            @method('PATCH')
            @csrf
            <div class="mb-3">
                <label for="image" class="form-label">Foto</label>
                <input class="form-control" type="file" id="image" name="foto">
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">Judul Berita</label>
                <input type="text" class="form-control" id="title" name="judul_berita"
                    value="{{ $berita->judul_berita }}" placeholder="Judul Berita">
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Isi Berita</label>
                <textarea class="form-control" id="description" name="isi" rows="3"
                    placeholder="Tulisakan Isi Berita">{{ $berita->isi }}</textarea>
            </div>
            <div class="mb-3">
                <label for="author" class="form-label">Author</label>
                <input type="text" class="form-control" id="author" name="author" value="{{ $berita->author }}"
                    placeholder="Author">
            </div>
            <a href="{{ route('berita.index') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-success">update</button>
        </form>
    </div>
@endsection