@extends('layouts.backend.main')

@section('konten')
    <div id="galeri" class="container-fluid pt-4 px-4">
        <div class="p-4 bg-white rounded shadow-sm">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h2 class="mb-0">Detail Galeri</h2>
                        <div>
                            <a href="{{ route('admin.galeri.edit', $galeri->id) }}" class="btn btn-primary btn-sm">Edit</a>
                            <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                        </div>
                    </div>

                    <dl class="row">
                        <dt class="col-sm-3">Judul Galeri</dt>
                        <dd class="col-sm-9">{{ $galeri->judul }}</dd>

                        <dt class="col-sm-3">Slug</dt>
                        <dd class="col-sm-9">{{ $galeri->slug }}</dd>

                        <dt class="col-sm-3">Deskripsi</dt>
                        <dd class="col-sm-9">{{ $galeri->deskripsi ?: 'Tidak ada deskripsi.' }}</dd>

                        <dt class="col-sm-3">Narasumber</dt>
                        <dd class="col-sm-9">{{ $galeri->narasumber ?: '-' }}</dd>

                        <dt class="col-sm-3">Tanggal</dt>
                        <dd class="col-sm-9">{{ $galeri->tanggal?->format('d-m-Y') ?? '-' }}</dd>

                        <dt class="col-sm-3">Foto</dt>
                        <dd class="col-sm-9">
                            <div class="row">
                                @forelse ($galeri->detailGaleri as $foto)
                                    <div class="col-sm-6 col-md-3 mb-3">
                                        <img src="{{ asset('storage/' . $foto->foto) }}" alt="Foto {{ $galeri->judul }}"
                                            class="img-fluid rounded"
                                            style="height: 200px; width: 100%; object-fit: cover;">
                                    </div>
                                @empty
                                    <span class="text-muted">Belum ada foto.</span>
                                @endforelse
                            </div>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
