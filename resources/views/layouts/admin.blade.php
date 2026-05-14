<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel - Celine Beauty</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <!-- Fallback CSS & JS for production when manifest not found -->
        <link rel="stylesheet" href="{{ asset('build/assets/css-CvhOIRu0.css') }}">
        <script src="{{ asset('build/assets/app-DaBYqt0m.js') }}" defer></script>
        <script src="{{ asset('js/alpinejs.min.js') }}" defer></script>
    @endif
    @yield('head')
</head>

<body class="bg-gradient-to-br from-rose-50 via-pink-50 to-purple-50 min-h-screen">
    <header class="bg-white/95 backdrop-blur-sm shadow-sm border-b sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Top Section -->
            <div class="flex justify-between items-center h-16 sm:h-20">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('assets/images/logo-celine.png') }}" alt="Celine Beauty Logo"
                        class="h-12 w-auto rounded-xl shadow-lg">
                    <div>
                        <h1
                            class="text-xl sm:text-2xl font-extrabold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                            Admin Panel</h1>
                        <p class="text-xs text-gray-400 font-medium hidden sm:block">Celine Beauty Management</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-4">
                    <!-- Mobile Menu Button -->
                    <button type="button"
                        class="md:hidden inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-pink-500"
                        onclick="toggleMobileMenu()">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" id="menu-icon">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg class="h-6 w-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            id="close-icon">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <!-- Desktop User Info -->
                    <span class="text-gray-600 text-sm hidden md:block">Welcome, Admin
                        {{ Auth::user()->name ?? 'Celine Beauty' }}</span>

                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="flex items-center gap-2 px-3 sm:px-4 py-2 bg-gradient-to-r from-pink-500 to-purple-500 text-white rounded-lg font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition text-sm">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h4a2 2 0 012 2v1" />
                            </svg>
                            <span class="hidden sm:inline">Logout</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center gap-2 py-3 border-t border-gray-100">
                <a href="{{ route('dashboard.admin') }}"
                    class="px-4 py-2 rounded-full font-semibold shadow-sm transition-all duration-200 text-sm {{ request()->routeIs('dashboard.admin') ? 'bg-gradient-to-r from-pink-500 to-purple-500 text-white ring-2 ring-pink-200' : 'bg-white text-pink-600 hover:bg-pink-50' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.bookings.index') }}"
                    class="px-4 py-2 rounded-full font-semibold shadow-sm transition-all duration-200 text-sm {{ request()->routeIs('admin.bookings.*') ? 'bg-gradient-to-r from-pink-500 to-purple-500 text-white ring-2 ring-pink-200' : 'bg-white text-pink-600 hover:bg-pink-50' }}">
                    Bookings
                </a>
                <a href="{{ url('/admin/services') }}"
                    class="px-4 py-2 rounded-full font-semibold shadow-sm transition-all duration-200 text-sm {{ request()->is('admin/services*') ? 'bg-gradient-to-r from-pink-500 to-purple-500 text-white ring-2 ring-pink-200' : 'bg-white text-pink-600 hover:bg-pink-50' }}">
                    Services
                </a>
                <a href="{{ route('admin.stylist-management.index') }}"
                    class="px-4 py-2 rounded-full font-semibold shadow-sm transition-all duration-200 text-sm {{ request()->routeIs('admin.stylist-management.*') ? 'bg-gradient-to-r from-pink-500 to-purple-500 text-white ring-2 ring-pink-200' : 'bg-white text-pink-600 hover:bg-pink-50' }}">
                    Stylists
                </a>
                <a href="{{ route('admin.voucher-management.index') }}"
                    class="px-4 py-2 rounded-full font-semibold shadow-sm transition-all duration-200 text-sm {{ request()->routeIs('admin.voucher-management.*') ? 'bg-gradient-to-r from-pink-500 to-purple-500 text-white ring-2 ring-pink-200' : 'bg-white text-pink-600 hover:bg-pink-50' }}">
                    Vouchers
                </a>
                <a href="{{ route('admin.users.index') }}"
                    class="px-4 py-2 rounded-full font-semibold shadow-sm transition-all duration-200 text-sm {{ request()->routeIs('admin.users.*') ? 'bg-gradient-to-r from-pink-500 to-purple-500 text-white ring-2 ring-pink-200' : 'bg-white text-pink-600 hover:bg-pink-50' }}">
                    Users
                </a>
                <a href="{{ route('admin.reviews.index') }}"
                    class="px-4 py-2 rounded-full font-semibold shadow-sm transition-all duration-200 text-sm {{ request()->routeIs('admin.reviews.*') ? 'bg-gradient-to-r from-pink-500 to-purple-500 text-white ring-2 ring-pink-200' : 'bg-white text-pink-600 hover:bg-pink-50' }}">
                    Reviews
                </a>
                <a href="{{ route('admin.settings') }}"
                    class="px-4 py-2 rounded-full font-semibold shadow-sm transition-all duration-200 text-sm {{ request()->routeIs('admin.settings') ? 'bg-gradient-to-r from-pink-500 to-purple-500 text-white ring-2 ring-pink-200' : 'bg-white text-pink-600 hover:bg-pink-50' }}">
                    Settings
                </a>
                @hasSection('admin_back')
                    <div>@yield('admin_back')</div>
                @endif
            </nav>
        </div>

        <!-- Mobile Navigation Menu -->
        <div class="md:hidden border-t border-gray-100 bg-white" id="mobile-menu" style="display: none;">
            <div class="px-4 py-3 space-y-1">
                <!-- User Info on Mobile -->
                <div class="px-3 py-2 text-sm text-gray-600 border-b border-gray-100 mb-2">
                    Welcome, Admin {{ Auth::user()->name ?? 'Celine Beauty' }}
                </div>

                <a href="{{ route('dashboard.admin') }}"
                    class="block px-3 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('dashboard.admin') ? 'bg-gradient-to-r from-pink-500 to-purple-500 text-white' : 'text-gray-700 hover:bg-pink-50 hover:text-pink-600' }}">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 5a2 2 0 012-2h4a2 2 0 012 2v0a2 2 0 01-2 2H10a2 2 0 01-2-2v0z"></path>
                        </svg>
                        <span>Dashboard</span>
                    </div>
                </a>

                <a href="{{ route('admin.bookings.index') }}"
                    class="block px-3 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.bookings.*') ? 'bg-gradient-to-r from-pink-500 to-purple-500 text-white' : 'text-gray-700 hover:bg-pink-50 hover:text-pink-600' }}">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 0V7a2 2 0 012-2h4a2 2 0 012 2v0M8 7v8a2 2 0 002 2h4a2 2 0 002-2V7M8 7H6a2 2 0 00-2 2v8a2 2 0 002 2h2m0 0h8m-8 0v4a2 2 0 002 2h4a2 2 0 002-2v-4">
                            </path>
                        </svg>
                        <span>Bookings</span>
                    </div>
                </a>

                <a href="{{ url('/admin/services') }}"
                    class="block px-3 py-3 rounded-lg font-medium transition-colors {{ request()->is('admin/services*') ? 'bg-gradient-to-r from-pink-500 to-purple-500 text-white' : 'text-gray-700 hover:bg-pink-50 hover:text-pink-600' }}">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                            </path>
                        </svg>
                        <span>Services</span>
                    </div>
                </a>

                <a href="{{ route('admin.stylist-management.index') }}"
                    class="block px-3 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.stylist-management.*') ? 'bg-gradient-to-r from-pink-500 to-purple-500 text-white' : 'text-gray-700 hover:bg-pink-50 hover:text-pink-600' }}">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                        <span>Stylists</span>
                    </div>
                </a>

                <a href="{{ route('admin.voucher-management.index') }}"
                    class="block px-3 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.voucher-management.*') ? 'bg-gradient-to-r from-pink-500 to-purple-500 text-white' : 'text-gray-700 hover:bg-pink-50 hover:text-pink-600' }}">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                            </path>
                        </svg>
                        <span>Vouchers</span>
                    </div>
                </a>

                <a href="{{ route('admin.users.index') }}"
                    class="block px-3 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-gradient-to-r from-pink-500 to-purple-500 text-white' : 'text-gray-700 hover:bg-pink-50 hover:text-pink-600' }}">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z">
                            </path>
                        </svg>
                        <span>Users</span>
                    </div>
                </a>

                <a href="{{ route('admin.reviews.index') }}"
                    class="block px-3 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.reviews.*') ? 'bg-gradient-to-r from-pink-500 to-purple-500 text-white' : 'text-gray-700 hover:bg-pink-50 hover:text-pink-600' }}">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                            </path>
                        </svg>
                        <span>Reviews</span>
                    </div>
                </a>

                <a href="{{ route('admin.settings') }}"
                    class="block px-3 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.settings') ? 'bg-gradient-to-r from-pink-500 to-purple-500 text-white' : 'text-gray-700 hover:bg-pink-50 hover:text-pink-600' }}">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>Settings</span>
                    </div>
                </a>

                @hasSection('admin_back')
                    <div class="mt-3 pt-3 border-t border-gray-100">@yield('admin_back')</div>
                @endif
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-8">
        @yield('content')
    </main>

    <script>
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            const menuIcon = document.getElementById('menu-icon');
            const closeIcon = document.getElementById('close-icon');

            if (mobileMenu.style.display === 'none' || mobileMenu.style.display === '') {
                mobileMenu.style.display = 'block';
                menuIcon.classList.add('hidden');
                closeIcon.classList.remove('hidden');
            } else {
                mobileMenu.style.display = 'none';
                menuIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
            }
        }

        // Close mobile menu when clicking on a link
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuLinks = document.querySelectorAll('#mobile-menu a');
            mobileMenuLinks.forEach(link => {
                link.addEventListener('click', function() {
                    const mobileMenu = document.getElementById('mobile-menu');
                    const menuIcon = document.getElementById('menu-icon');
                    const closeIcon = document.getElementById('close-icon');

                    mobileMenu.style.display = 'none';
                    menuIcon.classList.remove('hidden');
                    closeIcon.classList.add('hidden');
                });
            });

            // Close mobile menu when window is resized to desktop
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 768) {
                    const mobileMenu = document.getElementById('mobile-menu');
                    const menuIcon = document.getElementById('menu-icon');
                    const closeIcon = document.getElementById('close-icon');

                    mobileMenu.style.display = 'none';
                    menuIcon.classList.remove('hidden');
                    closeIcon.classList.add('hidden');
                }
            });
        });
    </script>

    @yield('scripts')
</body>

</html>
