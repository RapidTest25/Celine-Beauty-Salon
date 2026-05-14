@extends('layouts.app')

@section('content')
    @php
        use Illuminate\Support\Facades\DB;
        $settings = collect(DB::table('settings')->pluck('value', 'key'));
        $siteName = $settings['site_name'] ?? 'Celine Beauty';
        $sitePhone = $settings['site_phone'] ?? '';
        $siteAddress = $settings['site_address'] ?? '';
        $openHours = $settings['open_hours'] ?? '';
        $siteDescription = $settings['site_description'] ?? '';
        use Carbon\Carbon;

        $nextBooking = $bookings
            ->whereIn('status', ['pending', 'confirmed'])
            ->filter(fn($b) => Carbon::parse($b->date . ' ' . $b->time)->isFuture())
            ->sortBy(fn($b) => $b->date . ' ' . $b->time)
            ->first();
    @endphp

    <!-- Mobile Navigation Header -->
    <div class="bg-white/95 backdrop-blur-sm border-b border-pink-100 sticky top-0 z-50 lg:hidden">
        <div class="flex items-center justify-between px-4 py-3">
            <div class="flex items-center gap-3">
                <img src="{{ asset('assets/images/logo-celine.png') }}" alt="Celine Beauty Logo"
                    class="h-10 w-auto rounded-lg shadow-sm">
                <div>
                    <h1 class="text-lg font-bold">{{ Auth::user()->name }}</h1>
                    <p class="text-xs text-gray-500">User Dashboard</p>
                </div>
            </div>
            <button id="mobile-menu-toggle"
                class="p-2 rounded-lg hover:bg-pink-50 text-gray-600 transition-colors duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu-overlay" class="fixed inset-0 bg-black/50 z-50 hidden lg:hidden"></div>

    <!-- Mobile Menu -->
    <div id="mobile-menu"
        class="fixed top-0 right-0 h-full w-80 bg-white shadow-2xl transform translate-x-full transition-transform duration-300 z-50 lg:hidden">
        <div class="flex items-center justify-between p-4 border-b border-gray-100">
            <h2 class="text-lg font-bold text-gray-800">Menu</h2>
            <button id="mobile-menu-close" class="p-2 rounded-lg hover:bg-gray-100 text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="p-4">
            <!-- User Info -->
            <div class="flex items-center gap-3 p-3 bg-gradient-to-r from-pink-50 to-purple-50 rounded-xl mb-4">
                <img src="{{ asset('assets/images/logo-celine.png') }}" alt="Celine Beauty Logo"
                    class="w-12 h-12 rounded-lg shadow-sm">
                <div>
                    <div class="font-semibold text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="text-sm text-gray-600">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <div class="space-y-2 mb-6">
                <button onclick="showTab('upcoming'); closeMobileMenu();"
                    class="mobile-tab-btn w-full flex items-center gap-3 p-3 rounded-xl text-left hover:bg-pink-50 transition-colors duration-200 bg-gradient-to-r from-pink-500 to-purple-500 text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                        <path d="m9 16 2 2 4-4" />
                    </svg>
                    <span class="font-medium">Upcoming Appointments</span>
                </button>
                <button onclick="showTab('history'); closeMobileMenu();"
                    class="mobile-tab-btn w-full flex items-center gap-3 p-3 rounded-xl text-left hover:bg-pink-50 transition-colors duration-200 text-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 8v4l3 3" />
                        <path d="M3.05 11a9 9 0 1 1 .5 4m-.5-4v4h4" />
                    </svg>
                    <span class="font-medium">Booking History</span>
                </button>
                <button onclick="showTab('vouchers'); closeMobileMenu();"
                    class="mobile-tab-btn w-full flex items-center gap-3 p-3 rounded-xl text-left hover:bg-pink-50 transition-colors duration-200 text-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4" />
                        <path
                            d="M21 12c.552 0 1-.448 1-1V5a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v6c0 .552.448 1 1 1s1 .448 1 1-.448 1-1 1v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6c-.552 0-1-.448-1-1s.448-1 1-1z" />
                    </svg>
                    <span class="font-medium">My Vouchers</span>
                </button>
                <button onclick="showTab('profile'); closeMobileMenu();"
                    class="mobile-tab-btn w-full flex items-center gap-3 p-3 rounded-xl text-left hover:bg-pink-50 transition-colors duration-200 text-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                    <span class="font-medium">Profile</span>
                </button>
            </div>

            <!-- Actions -->
            <div class="space-y-3 pt-4 border-t border-gray-100">
                <a href="{{ route('booking.create') }}"
                    class="w-full bg-gradient-to-r from-pink-500 to-purple-500 text-white px-4 py-3 rounded-xl font-semibold text-center transition-all duration-200 shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    Book New Appointment
                </a>
                <form action="{{ route('logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit"
                        class="w-full text-red-600 hover:text-red-700 hover:bg-red-50 px-4 py-3 rounded-xl font-medium transition-all duration-200 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16,17 21,12 16,7" />
                            <line x1="21" y1="12" x2="9" y2="12" />
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-pink-50 via-purple-50 to-white min-h-screen py-8">
        <div class="max-w-6xl mx-auto px-2 sm:px-4">
            <!-- Desktop Header -->
            <div class="hidden lg:flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4 sm:gap-0">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('assets/images/logo-celine.png') }}" alt="Celine Beauty Logo"
                        class="h-12 w-auto rounded-xl shadow-lg">
                    <div>
                        <h1
                            class="text-2xl font-extrabold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                            My Dashboard</h1>
                        <p class="text-xs text-gray-400 font-medium">{{ $siteName }}</p>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row items-center gap-2 sm:gap-4">
                    <span class="text-gray-600 text-sm">Welcome, <span
                            class="font-semibold">{{ Auth::user()->name ?? 'Customer' }}</span></span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-pink-500 to-purple-500 text-white rounded-lg font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h4a2 2 0 012 2v1" />
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            <!-- Top Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6 mb-6">
                <!-- Book Appointment -->
                <div
                    class="bg-gradient-to-br from-pink-500 to-purple-500 text-white rounded-xl shadow-lg p-5 sm:p-6 flex flex-col justify-between min-h-[160px]">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M12 4v16m8-8H4" />
                            </svg>
                            <span class="text-lg sm:text-xl font-bold">Book Appointment</span>
                        </div>
                        <p class="mb-4 text-sm sm:text-base">Schedule your next beauty session</p>
                    </div>
                    <a href="{{ route('booking.create') }}"
                        class="bg-white text-pink-600 font-semibold px-4 sm:px-5 py-2 rounded-lg shadow hover:bg-pink-100 transition text-sm sm:text-base">Book
                        Now</a>
                </div>
                <!-- Next Appointment -->
                <div class="bg-white rounded-xl shadow-lg p-5 sm:p-6 flex flex-col justify-between min-h-[160px]">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-7 h-7 text-blue-500" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="4" />
                            <path d="M8 2v4M16 2v4M3 10h18" />
                        </svg>
                        <span class="text-lg sm:text-xl font-bold">Next Appointment</span>
                    </div>
                    @if ($nextBooking)
                        <div class="flex flex-col gap-1">
                            <div class="font-semibold text-pink-600 text-base md:text-lg">
                                {{ $nextBooking->service->name ?? '-' }}
                                <span
                                    class="inline-block bg-gradient-to-r from-pink-100 to-purple-100 px-2 py-0.5 rounded-full text-xs font-semibold text-pink-600 ml-2">ID:
                                    {{ $nextBooking->id }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-gray-500 text-sm">
                                <svg class="w-4 h-4 text-pink-400" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M8 7V3M16 7V3M4 11h16M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                {{ $nextBooking->date }}
                                <svg class="w-4 h-4 text-purple-400 ml-2" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M12 6v6l4 2" />
                                </svg>
                                {{ $nextBooking->time }}
                            </div>
                            <div class="flex items-center gap-2 mt-1">
                                <span
                                    class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold {{ match ($nextBooking->status) {
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'confirmed' => 'bg-green-100 text-green-700',
                                        'completed' => 'bg-purple-100 text-purple-700',
                                        'cancelled' => 'bg-red-100 text-red-700',
                                        default => 'bg-gray-100 text-gray-500',
                                    } }}">
                                    {{ ucfirst($nextBooking->status) }}
                                </span>
                                <a href="{{ route('booking.show', $nextBooking->id) }}"
                                    class="inline-flex items-center gap-1 bg-gradient-to-r from-pink-500 to-purple-500 text-white px-3 py-1 rounded-full font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition text-xs ml-1">
                                    View Details
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="text-gray-500 text-sm">No upcoming appointments</div>
                    @endif
                </div>
                <!-- Profile -->
                <div class="bg-white rounded-xl shadow-lg p-5 sm:p-6 flex flex-col justify-between min-h-[160px]">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-7 h-7 text-green-500" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M5.121 17.804A9 9 0 1112 21a9 9 0 01-6.879-3.196z" />
                            <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="text-lg sm:text-xl font-bold">Profile</span>
                    </div>
                    <div>
                        <div class="font-semibold text-sm sm:text-base">Customer</div>
                        <div class="text-gray-500 text-xs sm:text-sm">{{ Auth::user()->email }}</div>
                    </div>
                </div>
            </div>

            <!-- Desktop Tab Bar -->
            <div class="mb-4 hidden lg:flex gap-2 overflow-x-auto pb-2">
                <button id="tab-btn-upcoming"
                    class="px-6 py-2 rounded-full font-bold shadow transition-all duration-200 bg-gradient-to-r from-pink-500 to-purple-500 text-white ring-2 ring-pink-200 whitespace-nowrap min-w-[160px]"
                    onclick="showTab('upcoming')">Upcoming Appointments</button>
                <button id="tab-btn-history"
                    class="px-6 py-2 rounded-full font-bold shadow transition-all duration-200 bg-white text-pink-500 hover:bg-pink-50 whitespace-nowrap min-w-[160px]"
                    onclick="showTab('history')">Booking History</button>
                <button id="tab-btn-vouchers"
                    class="px-6 py-2 rounded-full font-bold shadow transition-all duration-200 bg-white text-pink-500 hover:bg-pink-50 whitespace-nowrap min-w-[160px]"
                    onclick="showTab('vouchers')">My Vouchers</button>
                <button id="tab-btn-profile"
                    class="px-6 py-2 rounded-full font-bold shadow transition-all duration-200 bg-white text-pink-500 hover:bg-pink-50 whitespace-nowrap min-w-[160px]"
                    onclick="showTab('profile')">Profile</button>
            </div>

            <!-- Tab Contents -->
            <div id="tab-upcoming" class="tab-content transition-all duration-300">
                <div class="bg-white rounded-xl shadow p-4 sm:p-8">
                    <h2 class="text-xl sm:text-2xl font-bold mb-2">Upcoming Appointments</h2>
                    <p class="text-gray-500 mb-6 sm:mb-8 text-sm sm:text-base">Your scheduled beauty sessions</p>
                    @php
                        $upcoming = $bookings->whereIn('status', ['pending', 'confirmed'])->sortBy('date');
                    @endphp
                    @if ($upcoming->count())
                        <div class="space-y-4">
                            @foreach ($upcoming as $booking)
                                <div
                                    class="p-4 rounded-2xl border border-pink-100 bg-white shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all flex flex-col md:flex-row md:items-center md:justify-between gap-4 group">
                                    <div class="flex items-center gap-4 flex-1 min-w-0">
                                        <div class="flex flex-col gap-1 min-w-0">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="text-pink-500 font-bold text-base md:text-lg">
                                                    {{ $booking->service->name ?? '-' }}
                                                    <span
                                                        class="inline-block bg-gradient-to-r from-pink-100 to-purple-100 px-2 py-0.5 rounded-full text-xs font-semibold text-pink-600 ml-2">ID:
                                                        {{ $booking->id }}</span>
                                                </span>
                                                @if ($booking->status)
                                                    <span
                                                        class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold {{ match ($booking->status) {
                                                            'pending' => 'bg-yellow-100 text-yellow-700',
                                                            'confirmed' => 'bg-green-100 text-green-700',
                                                            'completed' => 'bg-purple-100 text-purple-700',
                                                            'cancelled' => 'bg-red-100 text-red-700',
                                                            default => 'bg-gray-100 text-gray-500',
                                                        } }}">
                                                        {{ ucfirst($booking->status) }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="flex items-center gap-3 text-gray-500 text-sm flex-wrap">
                                                <span class="flex items-center gap-1">
                                                    <svg class="w-4 h-4 text-pink-400" fill="none"
                                                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path
                                                            d="M8 7V3M16 7V3M4 11h16M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                    </svg>
                                                    {{ $booking->date }}
                                                </span>
                                                <span class="flex items-center gap-1">
                                                    <svg class="w-4 h-4 text-purple-400" fill="none"
                                                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <circle cx="12" cy="12" r="10" />
                                                        <path d="M12 6v6l4 2" />
                                                    </svg>
                                                    {{ $booking->time }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 md:justify-end flex-wrap">
                                        @if($booking->payment_status === "pending")
                                            <a href="{{ route("payment.show", $booking->id) }}"
                                                class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-500 to-cyan-500 text-white px-4 py-2 rounded-full font-semibold shadow hover:from-blue-600 hover:to-cyan-600 transition text-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                                Pay Now
                                            </a>
                                        @endif
                                        <a href="{{ route("booking.show", $booking->id) }}"
                                            class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-500 to-purple-500 text-white px-4 py-2 rounded-full font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition text-sm">
                                            View Details
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                                        </a>
                                        @if($booking->status === "pending")
                                            <form method="POST" action="{{ route("booking.cancel", $booking->id) }}" onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center gap-2 bg-red-100 text-red-600 px-4 py-2 rounded-full font-semibold shadow hover:bg-red-200 transition text-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                                                    Cancel
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-8 sm:py-10">
                            <svg class="w-12 h-12 sm:w-16 sm:h-16 text-gray-300 mb-4" fill="none"
                                stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path
                                    d="M8 7V3M16 7V3M4 11h16M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <div class="text-gray-500 mb-4 text-sm sm:text-base">No upcoming appointments</div>
                            <a href="{{ route('booking.create') }}"
                                class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-4 sm:px-5 py-2 rounded-lg font-semibold shadow text-sm sm:text-base">Book
                                Your First Appointment</a>
                        </div>
                    @endif
                </div>
            </div>
            <div id="tab-history" class="tab-content hidden transition-all duration-300">
                <div class="bg-white rounded-xl shadow p-4 sm:p-8">
                    <h2 class="text-xl sm:text-2xl font-bold mb-2">Booking History</h2>
                    <p class="text-gray-500 mb-6 sm:mb-8 text-sm sm:text-base">Your past appointments and services</p>
                    @php
                        $history = $bookings->whereIn('status', ['completed', 'cancelled'])->sortByDesc('date');
                    @endphp
                    @if ($history->count())
                        <div class="space-y-4">
                            @foreach ($history as $booking)
                                <div
                                    class="p-4 rounded-2xl border border-pink-100 bg-white shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all flex flex-col md:flex-row md:items-center md:justify-between gap-4 group">
                                    <div class="flex items-center gap-4 flex-1 min-w-0">
                                        <div class="flex flex-col gap-1 min-w-0">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span
                                                    class="text-pink-500 font-bold text-base md:text-lg">{{ $booking->service->name ?? '-' }}</span>
                                                @if ($booking->status)
                                                    <span
                                                        class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold {{ match ($booking->status) {
                                                            'pending' => 'bg-yellow-100 text-yellow-700',
                                                            'confirmed' => 'bg-green-100 text-green-700',
                                                            'completed' => 'bg-purple-100 text-purple-700',
                                                            'cancelled' => 'bg-red-100 text-red-700',
                                                            default => 'bg-gray-100 text-gray-500',
                                                        } }}">
                                                        {{ ucfirst($booking->status) }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="flex items-center gap-3 text-gray-500 text-sm flex-wrap">
                                                <span class="flex items-center gap-1">
                                                    <svg class="w-4 h-4 text-pink-400" fill="none"
                                                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path
                                                            d="M8 7V3M16 7V3M4 11h16M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                    </svg>
                                                    {{ $booking->date }}
                                                </span>
                                                <span class="flex items-center gap-1">
                                                    <svg class="w-4 h-4 text-purple-400" fill="none"
                                                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <circle cx="12" cy="12" r="10" />
                                                        <path d="M12 6v6l4 2" />
                                                    </svg>
                                                    {{ $booking->time }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center md:justify-end">
                                        <a href="{{ route('booking.show', $booking->id) }}"
                                            class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-500 to-purple-500 text-white px-4 py-2 rounded-full font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition text-sm">
                                            View Details
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path d="M9 5l7 7-7 7" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-8 sm:py-10">
                            <svg class="w-12 h-12 sm:w-16 sm:h-16 text-gray-300 mb-4" fill="none"
                                stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M12 8v4l3 3" />
                                <circle cx="12" cy="12" r="10" />
                            </svg>
                            <div class="text-gray-500 mb-4 text-sm sm:text-base">No booking history yet</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Vouchers Tab -->
            <div id="tab-vouchers" class="tab-content hidden transition-all duration-300">
                <div class="bg-white rounded-xl shadow p-4 sm:p-8">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold mb-2">Available Vouchers</h2>
                            <p class="text-gray-500 text-sm sm:text-base">Special offers just for you</p>
                        </div>
                        <div class="text-sm text-gray-500">
                            {{ $vouchers->count() }} voucher(s) available
                        </div>
                    </div>

                    @if ($vouchers->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($vouchers as $voucher)
                                <div class="group relative">
                                    <!-- Voucher Card -->
                                    <div
                                        class="bg-gradient-to-br from-white to-gray-50 rounded-2xl shadow-lg overflow-hidden border border-gray-100 transform transition-all duration-300 group-hover:scale-105 group-hover:shadow-xl">
                                        <!-- Card Header -->
                                        <div
                                            class="relative bg-gradient-to-r {{ $voucher->type === 'percentage' ? 'from-blue-500 to-blue-600' : 'from-green-500 to-green-600' }} px-5 py-6 text-white">
                                            <!-- Decoration -->
                                            <div
                                                class="absolute top-0 right-0 w-16 h-16 bg-white bg-opacity-10 rounded-full -translate-y-8 translate-x-8">
                                            </div>
                                            <div
                                                class="absolute bottom-0 left-0 w-12 h-12 bg-white bg-opacity-10 rounded-full translate-y-6 -translate-x-6">
                                            </div>

                                            <div class="relative z-10">
                                                <div class="flex items-center justify-between mb-3">
                                                    <div class="bg-white bg-opacity-20 px-2 py-1 rounded-full">
                                                        <span class="text-xs font-semibold uppercase tracking-wide">
                                                            {{ ucfirst($voucher->type) }}
                                                        </span>
                                                    </div>
                                                    @if ($voucher->usage_limit)
                                                        <div class="bg-white bg-opacity-20 px-2 py-1 rounded-full">
                                                            <span class="text-xs font-semibold">
                                                                {{ $voucher->usage_limit - $voucher->used_count }} left
                                                            </span>
                                                        </div>
                                                    @endif
                                                </div>

                                                <h3 class="text-lg font-bold mb-2">{{ $voucher->name }}</h3>
                                                <div class="text-3xl font-black mb-2">{{ $voucher->formatted_discount }}
                                                </div>

                                                @if ($voucher->min_amount > 0)
                                                    <p class="text-xs opacity-90">
                                                        Min. Rp {{ number_format($voucher->min_amount, 0, ',', '.') }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Card Body -->
                                        <div class="p-5">
                                            @if ($voucher->description)
                                                <p class="text-gray-600 mb-4 text-sm leading-relaxed">
                                                    {{ Str::limit($voucher->description, 80) }}</p>
                                            @endif

                                            <!-- Voucher Code -->
                                            <div class="bg-gray-50 rounded-lg p-3 mb-4">
                                                <div class="flex items-center justify-between">
                                                    <div>
                                                        <p class="text-xs text-gray-500 mb-1">Code</p>
                                                        <p class="text-lg font-bold font-mono text-gray-900">
                                                            {{ $voucher->code }}</p>
                                                    </div>
                                                    <button onclick="copyVoucherCode('{{ $voucher->code }}')"
                                                        class="bg-gradient-to-r from-pink-500 to-purple-600 text-white p-2 rounded-lg hover:from-pink-600 hover:to-purple-700 transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:ring-offset-2">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Voucher Info -->
                                            <div class="space-y-2 mb-4 text-sm">
                                                <div class="flex items-center justify-between">
                                                    <span class="text-gray-500">Valid Until:</span>
                                                    <span class="font-semibold text-gray-900">
                                                        {{ \Carbon\Carbon::parse($voucher->valid_until)->format('d M Y') }}
                                                    </span>
                                                </div>

                                                @if ($voucher->usage_limit)
                                                    <div class="flex items-center justify-between">
                                                        <span class="text-gray-500">Usage:</span>
                                                        <span class="font-semibold text-gray-900">
                                                            {{ $voucher->used_count }}/{{ $voucher->usage_limit }}
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Action Button -->
                                            <a href="{{ route('booking.create', ['voucher' => $voucher->code]) }}"
                                                class="w-full block text-center bg-gradient-to-r from-pink-500 to-purple-600 text-white py-3 px-4 rounded-xl font-semibold hover:from-pink-600 hover:to-purple-700 transition-all transform hover:scale-105">
                                                Use Now
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-12">
                            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">No Vouchers Available</h3>
                            <p class="text-gray-600 mb-6">Check back later for new special offers!</p>
                            <a href="{{ route('booking.create') }}"
                                class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-500 to-purple-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-pink-600 hover:to-purple-700 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                Book Appointment
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <div id="tab-profile" class="tab-content hidden transition-all duration-300">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                    <!-- Personal Info -->
                    <div
                        class="bg-white rounded-xl shadow p-6 sm:p-8 border border-pink-100 flex flex-col justify-between">
                        <h2 class="text-lg sm:text-xl font-bold mb-4">Personal Information</h2>
                        <div class="mb-3"><span class="font-semibold">Name</span><br>{{ Auth::user()->name }}</div>
                        <div class="mb-3"><span class="font-semibold">Email</span><br>{{ Auth::user()->email }}</div>
                        <div class="mb-3"><span class="font-semibold">Phone</span><br>{{ Auth::user()->phone ?? '-' }}
                        </div>
                        <a href="/profile/settings"
                            class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-500 to-purple-500 text-white px-4 py-2 rounded-full font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition text-sm mt-2 w-max">Edit
                            Profile & Settings <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <path d="M9 5l7 7-7 7" />
                            </svg></a>
                    </div>
                    <!-- Salon Info -->
                    <div
                        class="bg-white rounded-xl shadow p-6 sm:p-8 border border-pink-100 flex flex-col justify-between">
                        <h2 class="text-lg sm:text-xl font-bold mb-4">Salon Information</h2>
                        <div class="mb-3 flex items-start gap-2"><svg class="w-5 h-5 text-pink-500 mt-1" fill="none"
                                stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                                <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <div><span class="font-semibold">Address</span><br>{{ $siteAddress }}</div>
                        </div>
                        <div class="mb-3 flex items-start gap-2"><svg class="w-5 h-5 text-pink-500 mt-1" fill="none"
                                stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path
                                    d="M3 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm0 10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2v-2zm10-10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zm0 10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                            <div><span class="font-semibold">Phone</span><br>{{ $sitePhone }}</div>
                        </div>
                        <div class="mb-3 flex items-start gap-2"><svg class="w-5 h-5 text-pink-500 mt-1" fill="none"
                                stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M12 8v4l3 3" />
                                <circle cx="12" cy="12" r="10" />
                            </svg>
                            <div><span class="font-semibold">Hours</span><br>{{ $openHours }}</div>
                        </div>
                        <div class="mb-3 flex items-start gap-2"><svg class="w-5 h-5 text-pink-500 mt-1" fill="none"
                                stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M3 21v-4a2 2 0 012-2h14a2 2 0 012 2v4" />
                                <path d="M16 3.13a4 4 0 010 7.75" />
                            </svg>
                            <div><span class="font-semibold">Home Service</span><br>Available for selected services</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Mobile menu functionality
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            const overlay = document.getElementById('mobile-menu-overlay');

            if (mobileMenu.classList.contains('translate-x-full')) {
                mobileMenu.classList.remove('translate-x-full');
                overlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            } else {
                mobileMenu.classList.add('translate-x-full');
                overlay.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

        function closeMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            const overlay = document.getElementById('mobile-menu-overlay');

            mobileMenu.classList.add('translate-x-full');
            overlay.classList.add('hidden');
            document.body.style.overflow = '';
        }

        // Event listeners for mobile menu
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('mobile-menu-toggle');
            const closeBtn = document.getElementById('mobile-menu-close');
            const overlay = document.getElementById('mobile-menu-overlay');

            if (toggleBtn) toggleBtn.addEventListener('click', toggleMobileMenu);
            if (closeBtn) closeBtn.addEventListener('click', closeMobileMenu);
            if (overlay) overlay.addEventListener('click', closeMobileMenu);
        });

        function showTab(tab) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            document.getElementById('tab-' + tab).classList.remove('hidden');

            // Update desktop tab buttons
            const desktopButtons = {
                'upcoming': 'tab-btn-upcoming',
                'history': 'tab-btn-history',
                'vouchers': 'tab-btn-vouchers',
                'profile': 'tab-btn-profile'
            };

            // Reset all desktop tab buttons
            Object.values(desktopButtons).forEach(btnId => {
                const btn = document.getElementById(btnId);
                if (btn) {
                    btn.className =
                        'px-6 py-2 rounded-full font-bold shadow transition-all duration-200 bg-white text-pink-500 hover:bg-pink-50 whitespace-nowrap min-w-[160px]';
                }
            });

            // Activate current desktop tab button
            const activeDesktopBtn = document.getElementById(desktopButtons[tab]);
            if (activeDesktopBtn) {
                activeDesktopBtn.className =
                    'px-6 py-2 rounded-full font-bold shadow transition-all duration-200 bg-gradient-to-r from-pink-500 to-purple-500 text-white ring-2 ring-pink-200 whitespace-nowrap min-w-[160px]';
            }

            // Update mobile menu buttons
            document.querySelectorAll('.mobile-tab-btn').forEach(btn => {
                btn.className =
                    'mobile-tab-btn w-full flex items-center gap-3 p-3 rounded-xl text-left hover:bg-pink-50 transition-colors duration-200 text-gray-700';
            });

            // Find and activate current mobile tab button
            const mobileBtns = document.querySelectorAll('.mobile-tab-btn');
            mobileBtns.forEach(btn => {
                if (btn.onclick.toString().includes(`showTab('${tab}')`)) {
                    btn.className =
                        'mobile-tab-btn w-full flex items-center gap-3 p-3 rounded-xl text-left hover:bg-pink-50 transition-colors duration-200 bg-gradient-to-r from-pink-500 to-purple-500 text-white';
                }
            });
        }

        function copyVoucherCode(code) {
            navigator.clipboard.writeText(code).then(function() {
                showToast('Voucher code "' + code + '" copied to clipboard!');
            }).catch(function() {
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = code;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                showToast('Voucher code "' + code + '" copied to clipboard!');
            });
        }

        function showToast(message) {
            // Create toast if it doesn't exist
            let toast = document.getElementById('toast');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'toast';
                toast.className =
                    'fixed top-4 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg transform translate-x-full transition-transform duration-300';
                toast.innerHTML = `
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span id="toast-message">${message}</span>
                </div>
            `;
                document.body.appendChild(toast);
            } else {
                document.getElementById('toast-message').textContent = message;
            }

            toast.classList.remove('translate-x-full');

            setTimeout(() => {
                toast.classList.add('translate-x-full');
            }, 3000);
        }

        // Default tab
        showTab('upcoming');
    </script>
@endsection
