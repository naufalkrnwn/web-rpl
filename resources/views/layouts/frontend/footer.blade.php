<footer id="footer" class="frontend-footer mt-5">
    <div class="container footer-main py-5">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="footer-brand d-flex align-items-center mb-3">
                    <span class="footer-brand-icon" aria-hidden="true">
                        <i class="fa fa-code"></i>
                    </span>
                    <div>
                        <h2 class="footer-brand-title mb-1">Jurusan RPL / PPLG</h2>
                        <p class="footer-brand-subtitle mb-0">SMKN 1 Lubuk Sikaping</p>
                    </div>
                </div>
                <p class="footer-description mb-4">
                    Membentuk generasi pengembang perangkat lunak yang unggul secara teknis, beretika profesional,
                    dan siap berkontribusi di ekosistem industri digital.
                </p>
                <address class="footer-address mb-0">
                    <strong>Alamat:</strong> Jl. Prof. Dr. Hamka No. 26, Tanjuang Baringin, Lubuk Sikaping,
                    Kabupaten Pasaman, Sumatera Barat 26318
                </address>
                <p class="footer-contact mb-1">
                    <strong>Email Jurusan:</strong>
                    <a href="mailto:RPLSKANSA@gmail.com">RPLSKANSA@gmail.com</a>
                </p>
                <p class="footer-contact mb-0">
                    <strong>WhatsApp:</strong>
                    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer">
                        +62 812-3456-7890
                    </a>
                </p>
            </div>

            <div class="col-md-6 col-lg-3">
                <h3 class="footer-heading">Navigasi Cepat</h3>
                <nav class="footer-navigation" aria-label="Navigasi footer">
                    <a href="{{ route('index') }}#profil">Profil &amp; Visi Misi</a>
                    <a href="{{ route('index') }}#kurikulum">Kurikulum Kelas X–XII</a>
                    <a href="{{ route('frontend.project.index') }}">Portofolio Karya Siswa</a>
                    <a href="{{ route('frontend.galeri.index') }}">Galeri Kegiatan</a>
                    <a href="{{ route('berita.index') }}">Informasi Berita</a>
                </nav>
            </div>

            <div class="col-lg-4">
                <h3 class="footer-heading">Kemitraan &amp; Pengelolaan</h3>
                <p class="footer-description mb-4">
                    Dunia usaha dan industri dapat melihat portofolio karya siswa untuk mengenal kompetensi keahlian
                    dan menjajaki peluang kolaborasi.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('frontend.project.index') }}" class="btn footer-cta-primary">
                        Jelajahi Portofolio
                    </a>
                    <a href="{{ route('login') }}" class="btn footer-cta-secondary">
                        <i class="fa fa-lock me-2" aria-hidden="true"></i>Login Admin
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center gap-2 mt-5 pt-4">
            <p class="mb-0">&copy; {{ date('Y') }} Jurusan RPL / PPLG, SMKN 1 Lubuk Sikaping.</p>
            <p class="footer-credit mb-0">
                Designed by <a href="https://htmlcodex.com">HTML Codex</a>, distributed by
                <a href="https://themewagon.com">ThemeWagon</a>.
            </p>
        </div>
    </div>
</footer>
