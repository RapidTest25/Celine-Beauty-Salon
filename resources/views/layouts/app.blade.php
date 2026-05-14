<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <!-- Fallback CSS & JS for production when manifest not found -->
        <link rel="stylesheet" href="{{ asset('build/assets/css-CvhOIRu0.css') }}">
        <script src="{{ asset('build/assets/app-DaBYqt0m.js') }}" defer></script>
        <script src="{{ asset('js/alpinejs.min.js') }}" defer></script>
    @endif
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen">
        {{-- Tampilkan navigation default hanya jika bukan di landing page, dashboard user, booking/create, payment, booking/success, profile/settings, login, register, forgot-password, reset-password, atau voucher pages DAN hideNav tidak true --}}
        @if (
            (!isset($hideNav) || !$hideNav) &&
                !Request::is('/') &&
                !Request::is('dashboard') &&
                !Request::is('booking/create') &&
                !Request::is('booking/*') &&
                !Request::is('payment*') &&
                !Request::is('booking/success') &&
                !Request::is('success*') &&
                !Request::is('profile/settings') &&
                !Request::is('login') &&
                !Request::is('register') &&
                !Request::is('forgot-password') &&
                !Request::is('reset-password*') &&
                !Request::is('vouchers*') &&
                !Request::is('terms-of-service') &&
                !Request::is('privacy-policy'))
            @include('layouts.navigation')
        @endif

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main>
            @yield('content')
        </main>
    </div>
</body>

</html>
