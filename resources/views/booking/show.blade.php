@extends('layouts.app')
@section('content')
<div class="min-h-screen bg-gradient-to-br from-rose-50 via-pink-50 to-purple-50 py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <header class="bg-white/95 backdrop-blur-sm shadow-sm border-b sticky top-0 z-40 mb-8 rounded-xl">
            <div class="flex justify-between items-center h-16 px-4">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('assets/images/logo-celine.png') }}" alt="Celine Beauty Logo"
                        class="h-10 w-auto rounded-lg shadow-sm">
                    <div>
                        <h1 class="text-lg md:text-xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                            Booking #{{ $booking->id }}</h1>
                        <p class="text-xs text-gray-500">Detail Appointment</p>
                    </div>
                </div>
                <a href="/dashboard"
                    class="border-pink-200 text-pink-600 hover:bg-pink-50 bg-transparent border px-3 py-2 rounded-lg font-semibold flex items-center gap-2 text-sm">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M15 19l-7-7 7-7" />
                    </svg>
                    Dashboard
                </a>
            </div>
        </header>

        <!-- Status Banner -->
        @php
            $statusConfig = match($booking->status) {
                'confirmed' => ['bg' => 'from-green-400 to-emerald-500', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'text' => 'Booking Dikonfirmasi'],
                'completed' => ['bg' => 'from-purple-400 to-indigo-500', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'text' => 'Selesai'],
                'cancelled' => ['bg' => 'from-red-400 to-rose-500', 'icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z', 'text' => 'Dibatalkan'],
                default => ['bg' => 'from-amber-400 to-orange-500', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'text' => 'Menunggu Konfirmasi'],
            };
        @endphp
        <div class="bg-gradient-to-r {{ $statusConfig['bg'] }} rounded-2xl p-5 mb-6 text-white flex items-center gap-4">
            <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="{{ $statusConfig['icon'] }}"/>
                </svg>
            </div>
            <div>
                <h2 class="text-lg font-bold">{{ $statusConfig['text'] }}</h2>
                <div class="flex items-center gap-3 text-sm opacity-90">
                    <span>Payment: {{ ucfirst($booking->payment_status) }}</span>
                    @if($booking->payment_method)
                        <span>· {{ ucfirst(str_replace(['midtrans_', '_'], ['', ' '], $booking->payment_method)) }}</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Service Info -->
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-gradient-to-r from-pink-500 to-purple-500 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">{{ $booking->service->name ?? '-' }}</h3>
                        <p class="text-sm text-gray-500">{{ $booking->service->category ?? '' }} · {{ $booking->service->duration ?? '' }} min</p>
                    </div>
                </div>
            </div>

            <!-- Details Grid -->
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 bg-pink-50 rounded-xl">
                    <div class="flex items-center gap-2 mb-1">
                        <svg class="w-4 h-4 text-pink-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                        <p class="text-xs text-pink-600 font-medium">Tanggal</p>
                    </div>
                    <p class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($booking->date)->translatedFormat('l, d F Y') }}</p>
                </div>

                <div class="p-4 bg-purple-50 rounded-xl">
                    <div class="flex items-center gap-2 mb-1">
                        <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                        </svg>
                        <p class="text-xs text-purple-600 font-medium">Waktu</p>
                    </div>
                    <p class="font-bold text-gray-800">{{ $booking->time }}</p>
                </div>

                <div class="p-4 bg-blue-50 rounded-xl">
                    <div class="flex items-center gap-2 mb-1">
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <p class="text-xs text-blue-600 font-medium">Stylist</p>
                    </div>
                    <p class="font-bold text-gray-800">{{ $booking->stylist ?? '-' }}</p>
                </div>

                <div class="p-4 bg-green-50 rounded-xl">
                    <div class="flex items-center gap-2 mb-1">
                        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <p class="text-xs text-green-600 font-medium">Lokasi</p>
                    </div>
                    <p class="font-bold text-gray-800">{{ $booking->location === 'home' ? 'Home Service' : 'Di Salon' }}</p>
                    @if($booking->location === 'home' && $booking->home_address)
                        <p class="text-xs text-gray-500 mt-1">{{ $booking->home_address }}</p>
                    @elseif($booking->location === 'salon')
                        <p class="text-xs text-gray-500 mt-1">{{ $settings['site_address'] ?? '' }}</p>
                    @endif
                </div>
            </div>

            @if($booking->notes)
            <div class="px-6 pb-4">
                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-xs text-gray-500 font-medium mb-1">Catatan</p>
                    <p class="text-sm text-gray-700">{{ $booking->notes }}</p>
                </div>
            </div>
            @endif

            <!-- Payment Summary -->
            <div class="px-6 pb-6">
                <div class="p-5 bg-gradient-to-r from-pink-50 to-purple-50 rounded-xl border border-pink-100">
                    <h4 class="font-bold text-gray-800 mb-3">Ringkasan Pembayaran</h4>
                    <div class="space-y-2">
                        @if($booking->original_price && $booking->voucher_discount > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Harga Service</span>
                            <span>Rp {{ number_format($booking->original_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-green-600">
                            <span>Voucher ({{ $booking->voucher_code }})</span>
                            <span>- Rp {{ number_format($booking->voucher_discount, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t border-pink-200 pt-2 mt-2">
                        @endif
                            <div class="flex justify-between items-center">
                                <span class="font-bold text-gray-800">Total</span>
                                <span class="text-xl font-bold text-pink-600">Rp {{ number_format($booking->final_price ?: ($booking->service ? ($booking->location === 'home' ? $booking->service->home_price : $booking->service->price) : 0), 0, ',', '.') }}</span>
                            </div>
                        @if($booking->original_price && $booking->voucher_discount > 0)
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="px-6 pb-6 flex flex-wrap gap-3">
                @if($booking->status === 'pending' && $booking->payment_status === 'pending')
                <a href="{{ route('payment.show', $booking->id) }}"
                    class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-500 to-cyan-500 text-white px-5 py-2.5 rounded-xl font-semibold shadow hover:from-blue-600 hover:to-cyan-600 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Bayar Sekarang
                </a>
                <form method="POST" action="{{ route('booking.cancel', $booking->id) }}" onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 bg-red-100 text-red-600 px-5 py-2.5 rounded-xl font-semibold hover:bg-red-200 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                        Batalkan
                    </button>
                </form>
                @endif
                <a href="/dashboard"
                    class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-500 to-purple-500 text-white px-5 py-2.5 rounded-xl font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"/></svg>
                    Kembali ke Dashboard
                </a>
            </div>
        </div>

        <!-- Help -->
        <div class="mt-6 bg-white rounded-xl shadow p-5">
            <p class="font-medium text-gray-800 mb-2">Butuh bantuan?</p>
            <div class="flex flex-wrap gap-4 text-sm text-gray-600">
                <span>📞 {{ $settings['site_phone'] ?? '+62 896 6285 670' }}</span>
                <span>✉️ {{ $settings['site_email'] ?? 'info@celinebeauty.com' }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
