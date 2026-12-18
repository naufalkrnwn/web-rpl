@extends('layouts.backend.main')

@section('konten')
    <div class="container-fluid pt-4 px-4">
        <div class="p-4 bg-white rounded shadow-sm">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h2 class="mb-0">Detail Guru</h2>
                        <div>
                            <a href="{{ route('guru.edit', $guru->id) }}" class="btn btn-primary btn-sm">Edit</a>
                            <a href="{{ route('guru.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                        </div>
                    </div>

                    <dl class="row mb-0">
                        <dt class="col-sm-3">NIP</dt>
                        <dd class="col-sm-9">{{ $guru->nip }}</dd>
                        <dt class="col-sm-3">Nama Guru</dt>
                        <dd class="col-sm-9">{{ $guru->nama_guru }}</dd>
                        <dt class="col-sm-3">Mata Pelajaran</dt>
                        <dd class="col-sm-9">{{ $guru->mata_pelajaran }}</dd>
                        <dt class="col-sm-3">Pendidikan Terakhir</dt>
                        <dd class="col-sm-9">{{ $guru->pendidikan_terakhir ?: '-' }}</dd>
                        <dt class="col-sm-3">Email</dt>
                        <dd class="col-sm-9">{{ $guru->email ?: '-' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
