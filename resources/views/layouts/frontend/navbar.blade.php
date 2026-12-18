<!-- Topbar Start -->
    <div class="container-fluid tech-topbar px-0">
        <div class="row g-0 d-none d-lg-flex">
            <div class="col-lg-6 ps-5 text-start">
                <div class="tech-topbar-socials h-100 d-inline-flex align-items-center">
                    <span class="tech-topbar-label">Follow Us</span>
                    <a class="tech-social-link" href="" aria-label="Facebook" title="Facebook">
                        <i class="fab fa-facebook-f" aria-hidden="true"></i>
                    </a>
                    <a class="tech-social-link" href="" aria-label="Twitter" title="Twitter">
                        <i class="fab fa-twitter" aria-hidden="true"></i>
                    </a>
                    <a class="tech-social-link" href="" aria-label="LinkedIn" title="LinkedIn">
                        <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                    </a>
                    <a class="tech-social-link" href="" aria-label="Instagram" title="Instagram">
                        <i class="fab fa-instagram" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-end">
                <div class="tech-topbar-contact h-100 d-inline-flex align-items-center py-2 px-5">
                    <i class="fa fa-phone-alt me-2" aria-hidden="true"></i>
                    <span class="tech-topbar-label me-2">Call Us</span>
                    <span class="tech-topbar-phone">+62 812-3456-7890</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top tech-navbar py-0 pe-5">
        <a href="index.html" class="navbar-brand tech-navbar-brand ps-5 me-0">
            @if (file_exists(public_path('frontend/img/LOGOpplg.png')))
                <img src="{{ asset('frontend/img/LOGOpplg.png') }}" alt="Logo RPL/PPLG"
                    class="navbar-brand-logo tech-navbar-logo">
            @endif
            <h1 class="tech-navbar-brand-name m-0">RPL/PPLG</h1>
        </a>
        <button type="button" class="navbar-toggler collapsed tech-navbar-toggler me-0"
            data-bs-toggle="collapse"
            data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false"
            aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse tech-navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav tech-navbar-nav ms-auto p-4 p-lg-0">
                <a href="{{ route('index') }}#home" class="nav-item nav-link tech-nav-link active">Home</a>
                <a href="{{ route('index') }}#profil" class="nav-item nav-link tech-nav-link">Profile</a>
                <a href="{{ route('index') }}#kurikulum" class="nav-item nav-link tech-nav-link">Curriculum</a>
                <a href="{{ route('frontend.galeri.index') }}" class="nav-item nav-link tech-nav-link">Gallery</a>
                <a href="{{ route('frontend.ppdb.show') }}" class="nav-item nav-link tech-nav-link d-lg-none">Info PPDB</a>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link tech-nav-link dropdown-toggle" data-bs-toggle="dropdown"
                        aria-expanded="false">Pages</a>
                    <div class="dropdown-menu tech-dropdown-menu bg-light m-0">
                        <a href="{{ route('frontend.project.index') }}" class="dropdown-item">Projects</a>
                        <a href="feature.html" class="dropdown-item">Features</a>
                        <a href="team.html" class="dropdown-item">Our Team</a>
                        <a href="testimonial.html" class="dropdown-item">Testimonial</a>
                        <a href="404.html" class="dropdown-item">404 Page</a>
                    </div>
                </div>
                <a href="{{ route('index') }}#footer" class="nav-item nav-link tech-nav-link">Contact</a>
            </div>
            <a href="{{ route('frontend.ppdb.show') }}" class="btn tech-admission-btn px-3 d-none d-lg-flex">
                Info PPDB <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
            </a>
        </div>
    </nav>
    <!-- Navbar End -->