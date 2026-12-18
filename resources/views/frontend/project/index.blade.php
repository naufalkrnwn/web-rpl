@extends('layouts.frontend.main')

@section('konten')

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <p class="fw-medium text-uppercase text-primary mb-2">Project Kami</p>
            <h1 class="display-5 mb-3">Daftar Project</h1>
            <p class="text-muted mb-0">Lihat berbagai project yang telah kami kerjakan.</p>
        </div>

        <div class="row g-4">
            @forelse ($project as $item)
                <div class="col-lg-4 col-md-6">
                    <article class="card border-0 shadow-sm h-100">
                        <img src="{{ asset('storage/' . $item->gambar) }}"
                            class="card-img-top"
                            alt="{{ $item->judul }}"
                            style="height: 240px; object-fit: cover;">

                        <div class="card-body d-flex flex-column p-4">
                            @if ($item->kategori)
                                <span class="badge bg-primary align-self-start mb-3">
                                    {{ $item->kategori }}
                                </span>
                            @endif

                            <h5 class="card-title">{{ $item->judul }}</h5>

                            @if ($item->lokasi || $item->tanggal_project)
                                <p class="small text-muted mb-2">
                                    @if ($item->lokasi)
                                        {{ $item->lokasi }}
                                    @endif
                                    @if ($item->lokasi && $item->tanggal_project)
                                        &middot;
                                    @endif
                                    @if ($item->tanggal_project)
                                        {{ \Illuminate\Support\Carbon::parse($item->tanggal_project)->format('d-m-Y') }}
                                    @endif
                                </p>
                            @endif

                            <p class="card-text text-muted">
                                {{ \Illuminate\Support\Str::limit($item->deskripsi, 120) }}
                            </p>

                            <a href="{{ route('frontend.project.show', $item->slug) }}"
                                class="btn btn-primary btn-sm mt-auto align-self-start">
                                Lihat Detail
                            </a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-muted mb-0">Belum ada project untuk ditampilkan.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $project->links() }}
        </div>
    </div>
</section>

@endsection
