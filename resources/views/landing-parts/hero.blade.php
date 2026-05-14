<header class="bg-white/95 backdrop-blur-sm shadow-sm border-b sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-auto md:h-16 py-2 md:py-0">
            <div class="flex items-center space-x-3 flex-shrink-0">
                <img src="{{ asset('assets/images/logo-celine.png') }}" alt="Celine Beauty Logo"
                    class="h-10 w-auto rounded-lg shadow-sm">
                <div>
                    <h1
                        class="text-lg md:text-2xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent whitespace-nowrap">
                        Celine Beauty</h1>
                    <p class="text-xs text-gray-500 whitespace-nowrap">Professional Beauty Services</p>
                </div>
            </div>
            <nav class="hidden md:flex space-x-8">
                <a href="#services" class="text-gray-700 hover:text-pink-500 transition-colors">Services</a>
                <a href="#gallery" class="text-gray-700 hover:text-pink-500 transition-colors">Gallery</a>
                <a href="#about" class="text-gray-700 hover:text-pink-500 transition-colors">About</a>
                <a href="#contact" class="text-gray-700 hover:text-pink-500 transition-colors">Contact</a>
            </nav>
            <div class="flex space-x-2">
                <a href="/login"
                    class="border-pink-200 text-pink-600 hover:bg-pink-50 bg-transparent border px-3 py-2 rounded-lg font-semibold text-sm md:text-base">Login</a>
                <a href="/register"
                    class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-3 py-2 rounded-lg font-semibold text-sm md:text-base">Register</a>
            </div>
        </div>
    </div>
</header>

<!-- Hero Section -->
<section class="relative py-24 px-4 sm:px-6 lg:px-8 overflow-hidden" @if(isset($heroBg)) style="background-image: url('{{ $heroBg }}'); background-size: cover; background-position: center;" @endif>
    <div class="absolute inset-0 bg-gradient-to-r from-pink-500/10 to-purple-600/10"></div>
    <div class="max-w-7xl mx-auto text-center relative">
        <div class="mb-8">
            <span
                class="inline-block bg-pink-100 text-pink-700 border border-pink-200 rounded-full px-4 py-1 text-sm font-semibold mb-4">✨
                Premium Beauty Experience</span>
        </div>
        <h2 class="text-5xl md:text-7xl font-bold text-gray-900 mb-6">
            Your Beauty, Our <span
                class="text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-purple-600">Expertise</span>
        </h2>
        <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto leading-relaxed">
            Experience premium beauty services with Celine Beauty. We bring professional salon treatments to you -
            whether at our luxurious salon or in the comfort of your home.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
            <a href="{{ route('booking.create') }}"
                class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-8 py-4 text-lg rounded-lg font-semibold">Book
                Appointment</a>
            <a href="#services"
                class="px-8 py-4 text-lg border border-pink-200 text-pink-600 hover:bg-pink-50 bg-transparent rounded-lg font-semibold">View
                Services</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-2xl mx-auto">
            <div class="bg-white/80 backdrop-blur-sm p-6 rounded-2xl border border-pink-100 shadow-lg">
                <svg class="h-8 w-8 text-pink-500 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path
                        d="M9 17v-2a2 2 0 012-2h2a2 2 0 012 2v2m-6 0h6a2 2 0 002-2v-5a2 2 0 00-2-2h-1V7a2 2 0 00-2-2h-2a2 2 0 00-2 2v1H7a2 2 0 00-2 2v5a2 2 0 002 2z" />
                </svg>
                <h3 class="font-semibold text-gray-900 mb-2">At Our Salon</h3>
                <p class="text-gray-600 text-sm">Visit our luxurious salon for the full beauty experience</p>
            </div>
            <div class="bg-white/80 backdrop-blur-sm p-6 rounded-2xl border border-pink-100 shadow-lg">
                <svg class="h-8 w-8 text-pink-500 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6" />
                </svg>
                <h3 class="font-semibold text-gray-900 mb-2">Home Service</h3>
                <p class="text-gray-600 text-sm">Enjoy professional beauty treatments at your home</p>
            </div>
        </div>
    </div>
</section>
