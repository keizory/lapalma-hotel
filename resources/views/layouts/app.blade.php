<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'La Palma Hotel')</title>

    {{-- Favicon (optional) --}}
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    {{-- Tailwind (Vite) --}}
    @vite('resources/css/app.css')

    {{-- Swiper CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    {{-- Tambahan style dari child view --}}
    @stack('styles')
</head>
<body class="bg-gray-100 antialiased">

    {{-- Header / Navbar --}}
    @include('partials.header')

    {{-- Konten Utama --}}
    <main class="min-h-screen h-full">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

    {{-- Swiper JS --}}
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    {{-- File JS utama --}}
    @vite('resources/js/app.js')

    {{-- Script tambahan dari child view --}}
    @stack('scripts')
</body>
</html>
