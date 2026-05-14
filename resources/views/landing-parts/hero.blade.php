<header class="bg-white/95 backdrop-blur-sm shadow-sm border-b sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-auto md:h-16 py-2 md:py-0">
            <div class="flex items-center space-x-3 flex-shrink-0">
                <img src="{{ asset('assets/images/logo-celine.png') }}" alt="Celine Beauty Logo"
                    class="h-10 w-auto rounded-lg shadow-sm">
                <div>
                    <h1 class="text-lg md:text-2xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent whitespace-nowrap">
                        Celine Beauty</h1>
                    <p class="text-xs text-gray-500 whitespace-nowrap">Professional Beauty Services</p>
                </div>
            </div>
            <nav class="hidden md:flex space-x-8">
                <a href="#services" class="text-gray-700 hover:text-pink-500 transition-colors font-medium">Services</a>
                <a href="#gallery" class="text-gray-700 hover:text-pink-500 transition-colors font-medium">Gallery</a>
                <a href="#about" class="text-gray-700 hover:text-pink-500 transition-colors font-medium">About</a>
                <a href="#contact" class="text-gray-700 hover:text-pink-500 transition-colors font-medium">Contact</a>
            </nav>
            <div class="flex space-x-2">
                @auth
                    <a href="/dashboard"
                        class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-4 py-2 rounded-lg font-semibold text-sm md:text-base transition-all">Dashboard</a>
                @else
                    <a href="/login"
                        class="border-pink-200 text-pink-600 hover:bg-pink-50 bg-transparent border px-3 py-2 rounded-lg font-semibold text-sm md:text-base transition-all">Login</a>
                    <a href="/register"
                        class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-3 py-2 rounded-lg font-semibold text-sm md:text-base transition-all">Register</a>
                @endauth
            </div>
        </div>
    </div>
</header>

<!-- Hero Section -->
<section class="relative py-20 md:py-32 px-4 sm:px-6 lg:px-8 overflow-hidden" @if(isset($heroBg)) style="background-image: url('{{ $heroBg }}'); background-size: cover; background-position: center;" @endif>
    <div class="absolute inset-0 bg-gradient-to-br from-white/80 via-pink-50/60 to-purple-100/70"></div>
    <div class="max-w-7xl mx-auto text-center relative">
        <div class="mb-6 animate-fade-in">
            <span class="inline-flex items-center gap-2 bg-white/80 backdrop-blur text-pink-700 border border-pink-200 rounded-full px-5 py-2 text-sm font-semibold shadow-sm">
                <span class="w-2 h-2 bg-pink-500 rounded-full animate-pulse"></span>
                Premium Beauty Experience
            </span>
        </div>
        <h2 class="text-4xl md:text-6xl lg:text-7xl font-bold text-gray-900 mb-6 leading-tight">
            Your Beauty, Our<br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-purple-600">Expertise</span>
        </h2>
        <p class="text-lg md:text-xl text-gray-600 mb-10 max-w-2xl mx-auto leading-relaxed">
            Professional beauty services with premium products. Visit our salon or enjoy treatments at home.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center mb-16">
            <a href="{{ route('booking.create') }}"
                class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-8 py-4 text-lg rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all hover:-translate-y-0.5">
                Book Appointment
            </a>
            <a href="#services"
                class="px-8 py-4 text-lg border-2 border-pink-200 text-pink-600 hover:bg-pink-50 bg-white/80 backdrop-blur rounded-xl font-semibold transition-all hover:-translate-y-0.5">
                View Services
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-3xl mx-auto">
            <div class="bg-white/90 backdrop-blur-sm p-5 rounded-2xl border border-pink-100 shadow-lg hover:shadow-xl transition-all">
                <div class="w-12 h-12 bg-gradient-to-r from-pink-500 to-rose-500 rounded-xl flex items-center justify-center mx-auto mb-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-1">At Salon</h3>
                <p class="text-gray-500 text-sm">Full luxury experience</p>
            </div>
            <div class="bg-white/90 backdrop-blur-sm p-5 rounded-2xl border border-pink-100 shadow-lg hover:shadow-xl transition-all">
                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-indigo-500 rounded-xl flex items-center justify-center mx-auto mb-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-1">Home Service</h3>
                <p class="text-gray-500 text-sm">Beauty at your doorstep</p>
            </div>
            <div class="bg-white/90 backdrop-blur-sm p-5 rounded-2xl border border-pink-100 shadow-lg hover:shadow-xl transition-all">
                <div class="w-12 h-12 bg-gradient-to-r from-amber-500 to-orange-500 rounded-xl flex items-center justify-center mx-auto mb-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-1">Top Rated</h3>
                <p class="text-gray-500 text-sm">Trusted by 500+ clients</p>
            </div>
        </div>
    </div>
</section>

<style>
@keyframes fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
.animate-fade-in { animation: fade-in 0.8s ease-out both; }
</style>
