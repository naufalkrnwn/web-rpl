@extends('layouts.frontend.main')

@section('konten')
    <div class="container py-5">
        <div class="row g-4 align-items-start">
            <div class="col-lg-7">
                @if ($galeri->detailGaleri->isNotEmpty())
                    <div id="galeri-carousel-{{ $galeri->id }}" class="carousel slide" data-bs-interval="false">
                        <div class="carousel-inner rounded bg-light">
                            @foreach ($galeri->detailGaleri as $foto)
                                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                    <img src="{{ asset('storage/' . $foto->foto) }}" alt="{{ $galeri->judul }}"
                                        class="d-block w-100"
                                        style="height: 420px; object-fit: contain;">
                                </div>
                            @endforeach
                        </div>

                        @if ($galeri->detailGaleri->count() > 1)
                            <button class="carousel-control-prev" type="button"
                                data-bs-target="#galeri-carousel-{{ $galeri->id }}" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Sebelumnya</span>
                            </button>
                            <button class="carousel-control-next" type="button"
                                data-bs-target="#galeri-carousel-{{ $galeri->id }}" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Berikutnya</span>
                            </button>
                        @endif
                    </div>
                @else
                    <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted"
                        style="min-height: 280px;">
                        Belum ada foto untuk galeri ini.
                    </div>
                @endif
            </div>

            <div class="col-lg-5">
                <h2 class="h4 fw-bold mb-3">Deskripsi</h2>
                <p class="text-muted">
                    {{ $galeri->deskripsi ?: 'Tidak ada deskripsi.' }}
                </p>

                @if ($galeri->narasumber)
                    <p class="mb-2">
                        <i class="fas fa-user text-warning me-2" aria-hidden="true"></i>
                        <strong>Narasumber:</strong> {{ $galeri->narasumber }}
                    </p>
                @endif

                @if ($galeri->tanggal)
                    <p class="mb-4">
                        <i class="far fa-calendar-alt text-warning me-2" aria-hidden="true"></i>
                        <strong>Tanggal:</strong> {{ $galeri->tanggal->format('d-m-Y') }}
                    </p>
                @endif

                <a href="{{ route('frontend.galeri.index') }}" class="btn btn-secondary btn-sm">
                    Kembali ke Galeri
                </a>
            </div>
        </div>

    </div>
@endsection
