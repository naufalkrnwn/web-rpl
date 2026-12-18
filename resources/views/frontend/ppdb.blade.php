@extends('layouts.frontend.main')

@section('konten')
<main class="ppdb-page">
    <section class="ppdb-hero">
        <div class="container">
            <p class="ppdb-eyebrow"><i class="fas fa-graduation-cap me-2"></i>SMKN 1 Lubuk Sikaping</p>
            <h1>Informasi PPDB</h1>
            <p>Informasi resmi Penerimaan Peserta Didik Baru jurusan RPL/PPLG.</p>
        </div>
    </section>

    <section class="container ppdb-content">
        @if ($ppdb)
            <article class="ppdb-card wow fadeInUp">
                <div class="ppdb-card-heading">
                    <div>
                        <span class="ppdb-status"><i class="fas fa-check-circle me-1"></i>Informasi Terbaru</span>
                        <h2>{{ $ppdb->title }}</h2>
                        <p class="ppdb-year"><i class="far fa-calendar-alt me-2"></i>Tahun ajaran {{ $ppdb->academic_year }}</p>
                    </div>
                    <span class="ppdb-heading-icon"><i class="fas fa-user-graduate"></i></span>
                </div>

                @if ($ppdb->poster_path)
                    <div class="ppdb-poster-wrap">
                        <img class="ppdb-poster" src="{{ asset('storage/' . $ppdb->poster_path) }}" alt="Poster {{ $ppdb->title }}">
                    </div>
                @endif

                <div class="ppdb-description">{!! nl2br(e($ppdb->description)) !!}</div>

                @if ($ppdb->registration_opens_at || $ppdb->registration_closes_at)
                    <section class="ppdb-section">
                        <h3><i class="far fa-clock"></i> Jadwal Pendaftaran</h3>
                        <div class="ppdb-date-grid">
                            @if ($ppdb->registration_opens_at)
                                <div class="ppdb-date-item">
                                    <small>Pendaftaran dibuka</small>
                                    <strong>{{ $ppdb->registration_opens_at->format('d-m-Y') }}</strong>
                                </div>
                            @endif
                            @if ($ppdb->registration_closes_at)
                                <div class="ppdb-date-item">
                                    <small>Pendaftaran ditutup</small>
                                    <strong>{{ $ppdb->registration_closes_at->format('d-m-Y') }}</strong>
                                </div>
                            @endif
                        </div>
                    </section>
                @endif

                @foreach ([
                    'requirements' => ['Persyaratan Pendaftaran', 'fa-clipboard-check'],
                    'admission_paths' => ['Jalur Penerimaan', 'fa-route'],
                    'procedure' => ['Prosedur Pendaftaran', 'fa-list-ol'],
                ] as $field => $section)
                    @php
                        $items = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $ppdb->{$field} ?? ''))));
                    @endphp
                    @if (count($items))
                        <section class="ppdb-section" @if ($field === 'requirements') id="persyaratan" @endif>
                            <h3><i class="fas {{ $section[1] }}"></i>{{ $section[0] }}</h3>
                            <ul class="{{ $field === 'procedure' ? 'ppdb-steps' : 'ppdb-list' }}">
                                @foreach ($items as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </section>
                    @endif
                @endforeach

                @if ($ppdb->contact)
                    <section class="ppdb-contact">
                        <i class="fas fa-headset"></i>
                        <div><small>Kontak Panitia PPDB</small><strong>{{ $ppdb->contact }}</strong></div>
                    </section>
                @endif

                <div class="ppdb-actions">
                    @if ($ppdb->registration_url)
                        <a class="ppdb-button ppdb-button-primary" href="{{ $ppdb->registration_url }}" target="_blank" rel="noopener noreferrer">
                            Daftar Sekarang <i class="fas fa-external-link-alt ms-2"></i>
                        </a>
                    @endif
                    @if (trim($ppdb->requirements ?? '') !== '')
                        <a class="ppdb-button ppdb-button-secondary" href="#persyaratan">Lihat Persyaratan</a>
                    @endif
                    @if ($ppdb->announcement_url)
                        <a class="ppdb-button ppdb-button-secondary" href="{{ $ppdb->announcement_url }}" target="_blank" rel="noopener noreferrer">
                            Lihat Pengumuman <i class="fas fa-external-link-alt ms-2"></i>
                        </a>
                    @endif
                </div>
            </article>
        @else
            <article class="ppdb-empty-card wow fadeInUp">
                <span class="ppdb-empty-icon"><i class="far fa-calendar-alt"></i></span>
                <span class="ppdb-status ppdb-status-pending">Informasi Segera Hadir</span>
                <h2>Informasi PPDB Belum Tersedia</h2>
                <p>Terima kasih atas ketertarikan Anda untuk bergabung dengan SMKN 1 Lubuk Sikaping.</p>
                <p>Saat ini informasi Penerimaan Peserta Didik Baru (PPDB) untuk periode terbaru belum tersedia.</p>
                <p>Silakan kunjungi kembali halaman ini secara berkala untuk mendapatkan informasi terbaru mengenai jadwal pendaftaran, persyaratan, jalur penerimaan, dan informasi lainnya.</p>
                <p class="ppdb-empty-note">Tetap ikuti informasi resmi dari SMKN 1 Lubuk Sikaping.</p>
                <a href="{{ route('index') }}" class="ppdb-button ppdb-button-primary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Halaman Utama
                </a>
            </article>
        @endif
    </section>
</main>
@endsection
