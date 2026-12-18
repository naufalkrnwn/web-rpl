@extends('layouts.frontend.main')

@section('konten')

    <!-- Carousel Start -->
    <div id="home" class="container-fluid px-0 mb-5">
        <div id="header-carousel" class="carousel slide carousel-fade hero-carousel" data-bs-ride="carousel"
            data-bs-interval="6000">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="hero-carousel-image" src="{{ asset('frontend/img/SMK.jpeg') }}"
                        alt="Lingkungan SMKN 1 Lubuk Sikaping">
                    <div class="carousel-caption">
                        <div class="hero-content">
                            <p class="hero-eyebrow">SMKN 1 Lubuk Sikaping</p>
                            <h1 class="hero-title">Sekolah vokasi untuk <span>masa depan.</span></h1>
                            <p class="hero-description">
                                Membentuk generasi terampil, kreatif, dan siap berkarya melalui pendidikan kejuruan
                                yang relevan dengan perkembangan teknologi.
                            </p>
                            <div class="hero-actions">
                                <a href="{{ route('frontend.project.index') }}" class="hero-cta">
                                    Jelajahi Karya Kami <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                </a>
                                <a href="{{ route('frontend.ppdb.show') }}" class="hero-cta hero-ppdb-cta">
                                    Pendaftaran Siswa Baru
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="hero-carousel-image" src="{{ asset('frontend/img/RPL.jpeg') }}"
                        alt="Pembelajaran Rekayasa Perangkat Lunak">
                    <div class="carousel-caption">
                        <div class="hero-content">
                            <p class="hero-eyebrow">Belajar, Berkarya, Berinovasi</p>
                            <h2 class="hero-title">Rekayasa Perangkat <span>Lunak.</span></h2>
                            <p class="hero-description">
                                Dari ide menjadi solusi digital: asah kemampuan pemrograman, desain, dan kolaborasi
                                melalui pengalaman belajar berbasis proyek.
                            </p>
                            <div class="hero-actions">
                                <a href="{{ route('frontend.project.index') }}" class="hero-cta">
                                    Jelajahi Karya Kami <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                </a>
                                <a href="{{ route('frontend.ppdb.show') }}" class="hero-cta hero-ppdb-cta">
                                    Pendaftaran Siswa Baru
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev hero-carousel-control" type="button"
                data-bs-target="#header-carousel" data-bs-slide="prev" aria-label="Slide sebelumnya">
                <span class="hero-carousel-arrow" aria-hidden="true"><i class="bi bi-arrow-left"></i></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next hero-carousel-control" type="button"
                data-bs-target="#header-carousel" data-bs-slide="next" aria-label="Slide berikutnya">
                <span class="hero-carousel-arrow" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
                <span class="visually-hidden">Next</span>
            </button>
            <div class="carousel-indicators hero-carousel-indicators">
                <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="0"
                    class="active" aria-current="true" aria-label="Tampilkan slide 1"></button>
                <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="1"
                    aria-label="Tampilkan slide 2"></button>
            </div>
        </div>
    </div>
    <!-- Carousel End -->


    <!-- About Start -->
    <div id="profil" class="container-xxl py-5 profile-section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="profile-gallery">
                        <div class="profile-gallery-item wow fadeInUp" data-wow-delay="0.1s">
                            <img class="profile-gallery-image" src="{{ asset('frontend/img/coding2.jpg') }}"
                                alt="Kegiatan pembelajaran Rekayasa Perangkat Lunak">
                        </div>
                        <div class="profile-gallery-item wow fadeInDown" data-wow-delay="0.1s">
                            <img class="profile-gallery-image" src="{{ asset('frontend/img/coding.jpg') }}"
                                alt="Aktivitas siswa dalam bidang Rekayasa Perangkat Lunak">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                    <p class="fw-medium text-uppercase text-primary mb-2">Profil Kompetensi</p>
                    <h1 class="display-5 mb-4">Mengenal Rekayasa Perangkat Lunak</h1>
                    <p class="mb-4">Rekayasa Perangkat Lunak (RPL) atau Pengembangan Perangkat Lunak dan Gim (PPLG) merupakan bidang keahlian yang berfokus pada perancangan, pengembangan, pengujian, hingga pemeliharaan perangkat lunak berbasis web, mobile, dan desktop dengan pendekatan Project-Based Learning (Teaching Factory).
                    <div class="d-flex align-items-center mb-4">
                        <div class="flex-shrink-0 bg-primary p-4">
                            <h1 class="display-2">15 +</h1>
                            <h5 class="text-white">Years of</h5>
                            <h5 class="text-white">Experience</h5>
                        </div>
                        <div class="ms-4">
                            <p><i class="fa fa-check text-primary me-2"></i>Fullstack Web Development</p>
                            <p><i class="fa fa-check text-primary me-2"></i>Mobile Apps</p>
                            <p><i class="fa fa-check text-primary me-2"></i>UI/UX Design</p>
                            <p><i class="fa fa-check text-primary me-2"></i>Database Engineering</p>
                            <p class="mb-0"><i class="fa fa-check text-primary me-2"></i>Cloud Computing</p>
                        </div>
                    </div>
                    <div class="row pt-2">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 btn-lg-square rounded-circle bg-primary">
                                    <i class="fa fa-envelope-open text-white"></i>
                                </div>
                                <div class="ms-3">
                                    <p class="mb-2">Email us</p>
                                    <h5 class="mb-0">RPLSKANSA@gmail.com</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 btn-lg-square rounded-circle bg-primary">
                                    <i class="fa fa-phone-alt text-white"></i>
                                </div>
                                <div class="ms-3">
                                    <p class="mb-2">Call us</p>
                                    <h5 class="mb-0">+62 812-3456-7890</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Facts Start -->
    <div id="facts" class="container-fluid facts my-5 p-5">
        <div class="row g-5">
            <div class="col-md-6 col-xl-3 wow fadeIn" data-wow-delay="0.1s">
                <div class="text-center border p-5">
                    <i class="fa fa-certificate fa-3x text-white mb-3"></i>
                    <h1 class="display-2 text-primary mb-0" data-toggle="counter-up">25</h1>
                    <span class="fs-5 fw-semi-bold text-white">Years Experience</span>
                </div>
            </div>
            <div class="col-md-6 col-xl-3 wow fadeIn" data-wow-delay="0.3s">
                <div class="text-center border p-5">
                    <i class="fa fa-users-cog fa-3x text-white mb-3"></i>
                    <h1 class="display-2 text-primary mb-0" data-toggle="counter-up">135</h1>
                    <span class="fs-5 fw-semi-bold text-white">Team Members</span>
                </div>
            </div>
            <div class="col-md-6 col-xl-3 wow fadeIn" data-wow-delay="0.5s">
                <div class="text-center border p-5">
                    <i class="fa fa-users fa-3x text-white mb-3"></i>
                    <h1 class="display-2 text-primary mb-0" data-toggle="counter-up">957</h1>
                    <span class="fs-5 fw-semi-bold text-white">Happy Clients</span>
                </div>
            </div>
            <div class="col-md-6 col-xl-3 wow fadeIn" data-wow-delay="0.7s">
                <div class="text-center border p-5">
                    <i class="fa fa-check-double fa-3x text-white mb-3"></i>
                    <h1 class="display-2 text-primary mb-0" data-toggle="counter-up">1839</h1>
                    <span class="fs-5 fw-semi-bold text-white">Projects Done</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Facts End -->


    <!-- Features Start -->
    <div id="features" class="container-xxl py-5">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="position-relative me-lg-4">
                        <img class="img-fluid w-100" src="{{ asset('frontend/img/feature.jpg') }}" alt="Feature">
                        <span
                            class="position-absolute top-50 start-100 translate-middle bg-white rounded-circle d-none d-lg-block"
                            style="width: 120px; height: 120px;"></span>
                        <button type="button" class="btn-play" data-bs-toggle="modal"
                            data-src="https://www.youtube.com/embed/DWRcNpR6Kdc" data-bs-target="#videoModal">
                            <span></span>
                        </button>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <p class="fw-medium text-uppercase text-primary mb-2">Why Choosing Us!</p>
                    <h1 class="display-5 mb-4">Few Reasons Why People Choosing Us!</h1>
                    <p class="mb-4">Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit. Aliqu diam amet diam et
                        eos. Clita erat ipsum et lorem et sit, sed stet lorem sit clita duo justo magna dolore erat amet
                    </p>
                    <div class="row gy-4">
                        <div class="col-12">
                            <div class="d-flex">
                                <div class="flex-shrink-0 btn-lg-square rounded-circle bg-primary">
                                    <i class="fa fa-check text-white"></i>
                                </div>
                                <div class="ms-4">
                                    <h4>Experienced Workers</h4>
                                    <span>Clita erat ipsum et lorem et sit, sed stet lorem sit clita duo justo magna
                                        dolore erat amet</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex">
                                <div class="flex-shrink-0 btn-lg-square rounded-circle bg-primary">
                                    <i class="fa fa-check text-white"></i>
                                </div>
                                <div class="ms-4">
                                    <h4>Reliable Industrial Services</h4>
                                    <span>Clita erat ipsum et lorem et sit, sed stet lorem sit clita duo justo magna
                                        dolore erat amet</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex">
                                <div class="flex-shrink-0 btn-lg-square rounded-circle bg-primary">
                                    <i class="fa fa-check text-white"></i>
                                </div>
                                <div class="ms-4">
                                    <h4>24/7 Customer Support</h4>
                                    <span>Clita erat ipsum et lorem et sit, sed stet lorem sit clita duo justo magna
                                        dolore erat amet</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Features End -->


    <!-- Video Modal Start -->
    <div class="modal modal-video fade" id="videoModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content rounded-0">
                <div class="modal-header">
                    <h3 class="modal-title" id="exampleModalLabel">Youtube Video</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- 16:9 aspect ratio -->
                    <div class="ratio ratio-16x9">
                        <iframe class="embed-responsive-item" src="" id="video" allowfullscreen
                            allowscriptaccess="always" allow="autoplay"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Video Modal End -->


    <!-- Curriculum & Competency Start -->
    <div id="kurikulum" class="container-xxl curriculum-section py-5">
        <div class="container">
            <div class="curriculum-header d-flex align-items-end justify-content-between mb-4 wow fadeInUp"
                data-wow-delay="0.1s">
                <div>
                    <p class="curriculum-eyebrow mb-2">PETA JALAN BELAJAR</p>
                    <h1 class="curriculum-title mb-2">Kurikulum &amp; Kompetensi Keahlian</h1>
                    <p class="curriculum-subtitle mb-0">
                        Tahapan penguasaan teknologi terstruktur selama 3 tahun masa studi di SMK Teknologi Nusantara.
                    </p>
                </div>
                <ul class="nav curriculum-tabs" id="curriculumTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="class-x-tab" data-bs-toggle="tab"
                            data-bs-target="#class-x" type="button" role="tab" aria-controls="class-x"
                            aria-selected="true">Kelas X</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="class-xi-tab" data-bs-toggle="tab"
                            data-bs-target="#class-xi" type="button" role="tab" aria-controls="class-xi"
                            aria-selected="false">Kelas XI</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="class-xii-tab" data-bs-toggle="tab"
                            data-bs-target="#class-xii" type="button" role="tab" aria-controls="class-xii"
                            aria-selected="false">Kelas XII</button>
                    </li>
                </ul>
            </div>

            <div class="tab-content wow fadeInUp" data-wow-delay="0.2s" id="curriculumTabContent">
                <div class="tab-pane fade show active" id="class-x" role="tabpanel" aria-labelledby="class-x-tab">
                    <div class="curriculum-card">
                        <p class="curriculum-stage mb-2">Fase E &bull; Fondasi Rekayasa Perangkat Lunak</p>
                        <h2 class="curriculum-card-title mb-0">Kelas X: Dasar-dasar Pengembangan perangkat lunak &amp; gim</h2>
                        <hr class="curriculum-divider">
                        <p class="curriculum-description">
                            Membekali peserta didik dengan pemahaman komprehensif mengenai proses bisnis, perkembangan teknologi, wawasan kewirausahaan, serta fondasi teknis pemrograman sebagai pijakan sebelum masuk ke pengembangan sistem yang kompleks.
                        </p>
                        <div class="row g-3 curriculum-skills">
                            <div class="col-md-6">
                                <div class="competency-card">
                                    <span class="competency-number">01</span>
                                    <div>
                                        <h5>Proses Bisnis dan Manajemen Proyek Perangkat Lunak & Gim</h5>
                                        <p>Mempelajari alur kerja proyek perangkat lunak dan gim dari perencanaan hingga pemeliharaan.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="competency-card">
                                    <span class="competency-number">02</span>
                                    <div>
                                        <h5>Perkembangan Teknologi dan Isu Terkini</h5>
                                        <p>Mengenal tren teknologi digital, keamanan siber, dan aspek hukum terkait TI.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="competency-card">
                                    <span class="competency-number">03</span>
                                    <div>
                                        <h5>Profesi dan Kewirausahaan (Technopreneurship)</h5>
                                        <p>Menjelajahi jalur karier di industri IT serta peluang bisnis berbasis teknologi.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="competency-card">
                                    <span class="competency-number">04</span>
                                    <div>
                                        <h5>Dasar Pemrograman dan Pengelolaan Aset</h5>
                                        <p>Menguasai logika pemrograman dasar serta manajemen aset aplikasi dan gim.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="class-xi" role="tabpanel" aria-labelledby="class-xi-tab">
                    <div class="curriculum-card">
                        <p class="curriculum-stage mb-2">Fase F &bull; Pengembangan &amp; Integrasi Sistem</p>
                        <h2 class="curriculum-card-title mb-0">Kelas XI: Pengembangan Aplikasi &amp; Basis Data</h2>
                        <hr class="curriculum-divider">
                        <p class="curriculum-description">
                            Mengembangkan aplikasi berbasis web dengan basis data, autentikasi, pengujian, serta integrasi antarmuka
                            dan layanan menggunakan alur kerja kolaboratif.
                        </p>
                        <div class="row g-3 curriculum-skills">
                            <div class="col-md-6">
                                <div class="competency-card">
                                    <span class="competency-number">01</span>
                                    <div>
                                        <h5>Pemrograman Berorientasi Objek</h5>
                                        <p>Implementasi class, objek, pewarisan, dan pola desain dalam aplikasi.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="competency-card">
                                    <span class="competency-number">02</span>
                                    <div>
                                        <h5>Pengembangan Web Dinamis</h5>
                                        <p>Framework modern, routing, autentikasi, dan pengelolaan data pengguna.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="competency-card">
                                    <span class="competency-number">03</span>
                                    <div>
                                        <h5>Basis Data &amp; API</h5>
                                        <p>Perancangan relasional, SQL, REST API, dan integrasi layanan.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="competency-card">
                                    <span class="competency-number">04</span>
                                    <div>
                                        <h5>Pengujian &amp; Kolaborasi</h5>
                                        <p>Debugging, unit testing, version control, dan kerja tim berbasis proyek.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="class-xii" role="tabpanel" aria-labelledby="class-xii-tab">
                    <div class="curriculum-card">
                        <p class="curriculum-stage mb-2">Fase F &bull; Produksi &amp; Profesionalisasi</p>
                        <h2 class="curriculum-card-title mb-0">Kelas XII: Implementasi &amp; Distribusi Perangkat Lunak</h2>
                        <hr class="curriculum-divider">
                        <p class="curriculum-description">
                            Menyelesaikan produk digital secara profesional, melakukan deployment, pemeliharaan, dokumentasi,
                            serta mempresentasikan hasil pekerjaan melalui proyek nyata atau Teaching Factory.
                        </p>
                        <div class="row g-3 curriculum-skills">
                            <div class="col-md-6">
                                <div class="competency-card">
                                    <span class="competency-number">01</span>
                                    <div>
                                        <h5>Pengembangan Produk Digital</h5>
                                        <p>Analisis kebutuhan, perancangan arsitektur, dan implementasi fitur lengkap.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="competency-card">
                                    <span class="competency-number">02</span>
                                    <div>
                                        <h5>Deployment &amp; DevOps Dasar</h5>
                                        <p>Build, hosting, CI/CD, konfigurasi server, dan pemantauan aplikasi.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="competency-card">
                                    <span class="competency-number">03</span>
                                    <div>
                                        <h5>Quality Assurance</h5>
                                        <p>Pengujian fungsional, evaluasi performa, keamanan, dan ketahanan aplikasi.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="competency-card">
                                    <span class="competency-number">04</span>
                                    <div>
                                        <h5>Dokumentasi &amp; Presentasi</h5>
                                        <p>Dokumentasi teknis, user guide, portofolio, dan publikasi hasil karya.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Curriculum & Competency End -->


    <!-- Project Showcase Start -->
    <section id="project" class="showcase-section py-5">
        <div class="container">
            <div class="showcase-heading d-flex align-items-end justify-content-between mb-4">
                <div>
                    <p class="showcase-eyebrow mb-2">KARYA SISWA</p>
                    <h2 class="showcase-title mb-2">Showcase Project</h2>
                    <p class="showcase-subtitle mb-0">Jelajahi karya dan project terbaru yang telah dipublikasikan.</p>
                </div>
                <a href="{{ route('frontend.project.index') }}" class="showcase-all-link">
                    Semua Project <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <div class="row g-4">
                @forelse ($project as $item)
                    <div class="col-md-6 col-lg-4">
                        <article class="showcase-card h-100">
                            <a href="{{ route('frontend.project.show', $item->slug) }}"
                                class="showcase-preview" aria-label="Lihat detail {{ $item->judul }}">
                                <img src="{{ asset('storage/' . $item->gambar) }}"
                                    alt="{{ $item->judul }}" loading="lazy">
                                <span class="showcase-category">{{ $item->kategori ?: 'Project' }}</span>
                                <span class="showcase-open" aria-hidden="true">&nearr;</span>
                            </a>
                            <div class="showcase-body">
                                @if ($item->tanggal_project || $item->lokasi)
                                    <p class="showcase-meta">
                                        @if ($item->tanggal_project)
                                            {{ \Illuminate\Support\Carbon::parse($item->tanggal_project)->format('Y') }}
                                        @endif
                                        @if ($item->tanggal_project && $item->lokasi)
                                            <span aria-hidden="true">&bull;</span>
                                        @endif
                                        @if ($item->lokasi)
                                            {{ $item->lokasi }}
                                        @endif
                                    </p>
                                @endif
                                <h3 class="showcase-project-title">{{ $item->judul }}</h3>
                                <p class="showcase-description">
                                    {{ \Illuminate\Support\Str::limit($item->deskripsi, 115) }}
                                </p>
                                <div class="showcase-tags">
                                    @if ($item->kategori)
                                        <span>{{ $item->kategori }}</span>
                                    @endif
                                    @if ($item->lokasi)
                                        <span>{{ $item  ->lokasi }}</span>
                                    @endif  
                                </div>
                                <div class="showcase-footer">
                                    <span>{{ $item->tanggal_project ? \Illuminate\Support\Carbon::parse($item->tanggal_project)->format('d M Y') : 'Project pilihan' }}</span>
                                    <a href="{{ route('frontend.project.show', $item->slug) }}">
                                        Detail <span aria-hidden="true">&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="showcase-empty">
                            Project belum tersedia. Silakan kembali lagi nanti.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    <!-- Project Showcase End -->


    <!-- Team Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <p class="fw-medium text-uppercase text-primary mb-2">Our Team</p>
                <h1 class="display-5 mb-5">Dedicated Team Members</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item">
                        <img class="img-fluid" src="{{ asset('frontend/img/ZAKY.jpg') }}" alt="">
                        <div class="d-flex">
                            <div class="flex-shrink-0 btn-square bg-primary" style="width: 90px; height: 90px;">
                                <i class="fa fa-2x fa-share text-white"></i>
                            </div>
                            <div class="position-relative overflow-hidden bg-light d-flex flex-column justify-content-center w-100 ps-4"
                                style="height: 90px;">
                                <h5>Zaky Helmi Putra</h5>
                                <span class="text-primary">CEO & Founder</span>
                                <div class="team-social">
                                    <a class="btn btn-square btn-dark rounded-circle mx-1" href=""><i
                                            class="fab fa-facebook-f"></i></a>
                                    <a class="btn btn-square btn-dark rounded-circle mx-1" href=""><i
                                            class="fab fa-twitter"></i></a>
                                    <a class="btn btn-square btn-dark rounded-circle mx-1" href=""><i
                                            class="fab fa-instagram"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="team-item">
                        <img class="img-fluid" src="{{ asset('frontend/img/RAFIF.jpeg') }}" alt="">
                        <div class="d-flex">
                            <div class="flex-shrink-0 btn-square bg-primary" style="width: 90px; height: 90px;">
                                <i class="fa fa-2x fa-share text-white"></i>
                            </div>
                            <div class="position-relative overflow-hidden bg-light d-flex flex-column justify-content-center w-100 ps-4"
                                style="height: 90px;">
                                <h5>Rafif Anaqi</h5>
                                <span class="text-primary">Project Manager</span>
                                <div class="team-social">
                                    <a class="btn btn-square btn-dark rounded-circle mx-1" href=""><i
                                            class="fab fa-facebook-f"></i></a>
                                    <a class="btn btn-square btn-dark rounded-circle mx-1" href=""><i
                                            class="fab fa-twitter"></i></a>
                                    <a class="btn btn-square btn-dark rounded-circle mx-1" href=""><i
                                            class="fab fa-instagram"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="team-item">
                        <img class="img-fluid" src="{{ asset('frontend/img/NAUFAL.jpeg') }}" alt="">
                        <div class="d-flex">
                            <div class="flex-shrink-0 btn-square bg-primary" style="width: 90px; height: 90px;">
                                <i class="fa fa-2x fa-share text-white"></i>
                            </div>
                            <div class="position-relative overflow-hidden bg-light d-flex flex-column justify-content-center w-100 ps-4"
                                style="height: 90px;">
                                <h5>Naufal Kurniawan</h5>
                                <span class="text-primary">Engineer</span>
                                <div class="team-social">
                                    <a class="btn btn-square btn-dark rounded-circle mx-1" href=""><i
                                            class="fab fa-facebook-f"></i></a>
                                    <a class="btn btn-square btn-dark rounded-circle mx-1" href=""><i
                                            class="fab fa-twitter"></i></a>
                                    <a class="btn btn-square btn-dark rounded-circle mx-1" href=""><i
                                            class="fab fa-instagram"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team End -->


    <!-- Educator Profile Start -->
    <div class="container-xxl py-5 educator-section">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <p class="fw-medium text-uppercase text-primary mb-2">Tenaga Pendidik</p>
                <h1 class="display-5 mb-5">Tim Pengajar Produktif RPL</h1>
            </div>
            <div class="owl-carousel testimonial-carousel educator-carousel wow fadeInUp" data-wow-delay="0.1s">
                <article class="educator-card">
                    <img src="{{ asset('frontend/img/NAUFAL.jpeg') }}" alt="Hafiz Harafi">
                    <div class="educator-card-caption">
                        <span class="educator-role">Ketua Kompetensi Keahlian</span>
                        <h3>Hafiz Harafi, S.Pd</h3>
                        <p>Pengembangan kurikulum dan kemitraan industri</p>
                    </div>
                </article>
                <article class="educator-card">
                    <img src="{{ asset('frontend/img/NAUFAL.jpeg') }}" alt="Eka Setiawati">
                    <div class="educator-card-caption">
                        <span class="educator-role">Konsentrasi RPL</span>
                        <h3>Eka Setiawati, S.Kom</h3>
                        <p>Basis data dan pengembangan aplikasi</p>
                    </div>
                </article>
                <article class="educator-card">
                    <img src="{{ asset('frontend/img/NAUFAL.jpeg') }}" alt="Nelvi Yanti">
                    <div class="educator-card-caption">
                        <span class="educator-role">Konsentrasi RPL</span>
                        <h3>Nelvi Yanti, S.Kom</h3>
                        <p>Pengembangan web dan alur proyek digital</p>
                    </div>
                </article>
                <article class="educator-card">
                    <img src="{{ asset('frontend/img/NAUFAL.jpeg') }}" alt="Novi Mariani Dalimunte">
                    <div class="educator-card-caption">
                        <span class="educator-role">Konsentrasi RPL</span>
                        <h3>Novi Mariani Dalimunte, S.Pd</h3>
                        <p>UI/UX dan pengujian aplikasi</p>
                    </div>
                </article>
                <article class="educator-card">
                    <img src="{{ asset('frontend/img/NAUFAL.jpeg') }}" alt="Rikha Afrianny">
                    <div class="educator-card-caption">
                        <span class="educator-role">Pilihan Informatika</span>
                        <h3>Rikha Afrianny, S.Pd</h3>
                        <p>Informatika terapan dan solusi digital</p>
                    </div>
                </article>
                <article class="educator-card">
                    <img src="{{ asset('frontend/img/NAUFAL.jpeg') }}" alt="Rini Mulia Sari">
                    <div class="educator-card-caption">
                        <span class="educator-role">Dasar-dasar PPLG</span>
                        <h3>Rini Mulia Sari, S.Pd</h3>
                        <p>Logika pemrograman dan algoritma</p>
                    </div>
                </article>
            </div>
        </div>
    </div>
    <!-- Educator Profile End -->


    @endsection