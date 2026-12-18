@extends('layouts.frontend.main')

@section('konten')

<section class="py-5">
    <div class="container">

        <div class="mb-4">
            <a href="{{ url('/') }}#project"
                class="btn btn-secondary btn-sm">
                Kembali ke Project
            </a>
        </div>

        <div class="card border-0 shadow-sm">

            <img src="{{ asset('storage/' . $project->gambar) }}"
                class="card-img-top"
                style="height: 400px; object-fit: cover;"
                alt="{{ $project->judul }}">

            <div class="card-body p-4">

                @if ($project->kategori)
                    <span class="badge bg-primary mb-3">
                        {{ $project->kategori }}
                    </span>
                @endif

                <h2>{{ $project->judul }}</h2>

                <hr>

                <div class="row mb-3">

                    <div class="col-md-6">
                        <strong>Lokasi Project:</strong>
                        <p>{{ $project->lokasi ?? '-' }}</p>
                    </div>

                    <div class="col-md-6">
                        <strong>Tanggal Project:</strong>
                        <p>{{ $project->tanggal_project ?? '-' }}</p>
                    </div>

                </div>

                <h5>Deskripsi Project</h5>

                <p style="text-align: justify;">
                    {!! nl2br(e($project->deskripsi)) !!}
                </p>

                @if ($project->link_project)
                    <a href="{{ $project->link_project }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-primary">
                        Kunjungi Project
                    </a>
                @endif

            </div>
        </div>

    </div>
</section>

@endsection