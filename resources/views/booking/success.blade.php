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
                            Celine Beauty</h1>
                        <p class="text-xs text-gray-500">Professional Beauty Services</p>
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

        <!-- Success Card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Status Banner -->
            @if($booking->payment_status === 'paid')
            <div class="bg-gradient-to-r from-green-400 to-emerald-500 p-6 text-center text-white">
                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold">Pembayaran Berhasil!</h2>
                <p class="text-green-100 mt-1">Booking Anda telah dikonfirmasi</p>
            </div>
            @elseif($booking->payment_status === 'pending')
            <div class="bg-gradient-to-r from-amber-400 to-orange-500 p-6 text-center text-white">
                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold">Menunggu Pembayaran</h2>
                <p class="text-amber-100 mt-1">Silakan selesaikan pembayaran Anda</p>
            </div>
            @else
            <div class="bg-gradient-to-r from-red-400 to-rose-500 p-6 text-center text-white">
                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold">Pembayaran Gagal</h2>
                <p class="text-red-100 mt-1">Silakan coba lagi atau hubungi admin</p>
            </div>
            @endif

            <!-- Booking Details -->
            <div class="p-6 md:p-8">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Detail Booking</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 bg-pink-50 rounded-xl">
                        <p class="text-xs text-pink-500 font-medium mb-1">Service</p>
                        <p class="font-bold text-gray-800">{{ $booking->service->name ?? '-' }}</p>
                    </div>
                    <div class="p-4 bg-purple-50 rounded-xl">
                        <p class="text-xs text-purple-500 font-medium mb-1">Stylist</p>
                        <p class="font-bold text-gray-800">{{ $booking->stylist ?? '-' }}</p>
                    </div>
                    <div class="p-4 bg-blue-50 rounded-xl">
                        <p class="text-xs text-blue-500 font-medium mb-1">Tanggal & Waktu</p>
                        <p class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($booking->date)->translatedFormat('l, d F Y') }}</p>
                        <p class="text-sm text-gray-600">{{ $booking->time }}</p>
                    </div>
                    <div class="p-4 bg-green-50 rounded-xl">
                        <p class="text-xs text-green-500 font-medium mb-1">Lokasi</p>
                        <p class="font-bold text-gray-800 capitalize">{{ $booking->location === 'home' ? 'Home Service' : 'Di Salon' }}</p>
                        @if($booking->location === 'home' && $booking->home_address)
                            <p class="text-xs text-gray-500 mt-1">{{ $booking->home_address }}</p>
                        @endif
                    </div>
                </div>

                <!-- Payment Info -->
                <div class="mt-6 p-4 bg-gray-50 rounded-xl">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-xs text-gray-500 font-medium">Total Pembayaran</p>
                            <p class="text-2xl font-bold text-pink-600">Rp {{ number_format($booking->final_price ?? 0, 0, ',', '.') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-500 font-medium">Status</p>
                            <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold {{ match($booking->payment_status) {
                                'paid' => 'bg-green-100 text-green-700',
                                'pending' => 'bg-yellow-100 text-yellow-700',
                                'failed' => 'bg-red-100 text-red-700',
                                default => 'bg-gray-100 text-gray-500'
                            } }}">{{ ucfirst($booking->payment_status) }}</span>
                        </div>
                    </div>
                    @if($booking->voucher_code)
                    <div class="mt-3 pt-3 border-t border-gray-200 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Voucher: {{ $booking->voucher_code }}</span>
                            <span class="text-green-600">- Rp {{ number_format($booking->voucher_discount ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    @endif
                    @if($booking->midtrans_payment_type)
                    <div class="mt-2 text-xs text-gray-500">
                        Metode: {{ ucfirst(str_replace('_', ' ', $booking->midtrans_payment_type)) }}
                    </div>
                    @endif
                </div>

                <!-- What's Next -->
                <div class="mt-6 p-5 bg-gradient-to-r from-pink-50 to-purple-50 rounded-xl border border-pink-100">
                    <h4 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-pink-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Langkah Selanjutnya
                    </h4>
                    <div class="space-y-3 text-sm text-gray-700">
                        @if($booking->payment_status === 'paid')
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-green-500 text-white rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0">✓</div>
                            <p>Pembayaran telah dikonfirmasi</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-pink-500 text-white rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0">2</div>
                            <p>Tim kami akan menghubungi Anda 1 hari sebelum appointment</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-pink-500 text-white rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0">3</div>
                            <p>Datang tepat waktu sesuai jadwal yang telah ditentukan</p>
                        </div>
                        @else
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-amber-500 text-white rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0">1</div>
                            <p>Selesaikan pembayaran Anda</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-pink-500 text-white rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0">2</div>
                            <p>Kami akan verifikasi pembayaran dalam 1-2 jam</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-pink-500 text-white rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0">3</div>
                            <p>Konfirmasi akan dikirim via email dan WhatsApp</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="/dashboard"
                        class="w-full bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-semibold py-3 rounded-xl text-center transition">
                        Lihat Booking Saya
                    </a>
                    @if($booking->payment_status === 'pending')
                    <a href="{{ route('payment.show', $booking->id) }}"
                        class="w-full bg-gradient-to-r from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 text-white font-semibold py-3 rounded-xl text-center transition">
                        Bayar Sekarang
                    </a>
                    @else
                    <a href="/booking/create"
                        class="w-full border-pink-200 text-pink-600 hover:bg-pink-50 bg-transparent border font-semibold py-3 rounded-xl text-center transition">
                        Book Lagi
                    </a>
                    @endif
                </div>

                <!-- Contact -->
                <div class="mt-6 text-center text-sm text-gray-500 bg-gray-50 p-4 rounded-xl">
                    <p class="font-medium text-gray-700 mb-1">Butuh bantuan?</p>
                    <p>📞 WhatsApp: +62 896 6285 670 · ✉️ info@celinebeauty.com</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
