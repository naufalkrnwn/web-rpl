<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Belajar Laravel 12 RPL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @include('layouts.frontend.css')
</head>

<body class="{{ request()->routeIs('index') ? 'home-page' : '' }}">

    {{-- Spinner Start --}}
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary"
            role="status" style="width: 3rem; height: 3rem;">
        </div>
    </div>
    {{-- Spinner End --}}

    {{-- Navbar --}}
    @include('layouts.frontend.navbar')

    {{-- Content --}}
    @yield('konten')

    {{-- Footer --}}
    @include('layouts.frontend.footer')

    {{-- JavaScript --}}
    @include('layouts.frontend.js')

</body>
</html>
