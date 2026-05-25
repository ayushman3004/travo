<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'TRAVO — Discover amazing destinations, plan your perfect trip, and create unforgettable travel experiences.')">

    <title>@yield('title', config('app.name', 'TRAVO')) — {{ config('app.name', 'TRAVO') }}</title>

    <!-- Google Fonts: Inter + Outfit + Playfair Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-travo-dark text-gray-100 min-h-screen flex flex-col overflow-x-hidden">

    {{-- Flash Messages --}}
    @include('components.flash-message')

    {{-- Navbar --}}
    @include('components.navbar')

    {{-- Page Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('components.footer')

    {{-- Stack for page-specific scripts --}}
    @stack('scripts')
</body>
</html>
