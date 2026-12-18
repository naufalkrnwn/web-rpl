@extends('layouts.frontend.main')

@section('konten')

<div class="container py-5">

    <div class="text-center mb-5">
        <h2>Galeri</h2>
        <p>Dokumentasi kegiatan dan berbagai momen kami.</p>
    </div>

    <div class="row">

        @forelse($galeri as $item)
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card shadow-sm h-100">
                    @if ($item->detailGaleri->isNotEmpty())
                        <img src="{{ asset('storage/' . $item->detailGaleri->first()->foto) }}"
                            alt="{{ $item->judul }}" class="card-img-top"
                            style="height:250px; object-fit:cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center text-muted"
                            style="height:250px;">
                            Belum ada foto
                        </div>
                    @endif

                    <div class="card-body">
                        <h5 class="card-title">{{ $item->judul }}</h5>
                        <p class="card-text">{{ Str::limit($item->deskripsi, 80) }}</p>
                        <p class="small text-muted">
                            {{ $item->detailGaleri->count() }} foto
                        </p>
                        <a href="{{ route('frontend.galeri.show', $item->slug) }}" class="btn btn-primary">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted">
                Belum ada galeri.
            </div>
        @endforelse

    </div>

    {{ $galeri->links() }}

</div>

@endsection