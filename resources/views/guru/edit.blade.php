@extends('layouts.backend.main')

@section('konten')
    <div class="container-fluid pt-4 px-4">
        <div class="p-4 bg-white rounded shadow-sm">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <h2 class="mb-4">Edit Guru</h2>
                    <form action="{{ route('guru.update', $guru->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label for="nip" class="form-label">NIP</label>
                            <input id="nip" name="nip" class="form-control"
                                value="{{ old('nip', $guru->nip) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama_guru" class="form-label">Nama Guru</label>
                            <input id="nama_guru" name="nama_guru" class="form-control"
                                value="{{ old('nama_guru', $guru->nama_guru) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="mata_pelajaran" class="form-label">Mata Pelajaran</label>
                            <input id="mata_pelajaran" name="mata_pelajaran" class="form-control"
                                value="{{ old('mata_pelajaran', $guru->mata_pelajaran) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="pendidikan_terakhir" class="form-label">Pendidikan Terakhir</label>
                            <input id="pendidikan_terakhir" name="pendidikan_terakhir" class="form-control"
                                value="{{ old('pendidikan_terakhir', $guru->pendidikan_terakhir) }}" required>
                        </div>
                        <div class="mb-4">
                            <label for="email" class="form-label">Email</label>
                            <input id="email" type="email" name="email" class="form-control"
                                value="{{ old('email', $guru->email) }}" required>
                        </div>

                        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                        <a href="{{ route('guru.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
