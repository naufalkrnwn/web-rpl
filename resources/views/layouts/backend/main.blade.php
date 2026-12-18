<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Admin RPL/PPLG')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
    @include('layouts.backend.css')
</head>

<body>
    <div class="admin-shell position-relative d-flex p-0">
        {{-- sidebar --}}
        @include('layouts.backend.sidebar')

        <div class="content">
            {{-- navbar --}}
            @include('layouts.backend.navbar')
            <!-- Content Start -->
            @yield('konten')
            <!-- Content End -->

            @include('layouts.backend.footer')
        </div>

        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    @include('layouts.backend.js')
</body>

</html>