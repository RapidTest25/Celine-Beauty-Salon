@extends('layouts.app')
@section('content')
<div class="min-h-screen bg-gradient-to-br from-rose-50 via-pink-50 to-purple-50 py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8" x-data="paymentPage()">
        <!-- Header -->
        <header class="bg-white/95 backdrop-blur-sm shadow-sm border-b sticky top-0 z-40 mb-8 rounded-xl">
            <div class="flex justify-between items-center h-16 px-4">
                <div class="flex items-center space-x-3 flex-shrink-0">
                    <img src="{{ asset('assets/images/logo-celine.png') }}" alt="Celine Beauty Logo"
                        class="h-10 w-auto rounded-lg shadow-sm">
                    <div>
                        <h1 class="text-lg md:text-xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent whitespace-nowrap">
                            Payment</h1>
                        <p class="text-xs text-gray-500 whitespace-nowrap">Complete your booking</p>
                    </div>
                </div>
                <a href="/dashboard"
                    class="border-pink-200 text-pink-600 hover:bg-pink-50 bg-transparent border px-3 py-2 rounded-lg font-semibold flex items-center gap-2 text-sm md:text-base whitespace-nowrap">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M15 19l-7-7 7-7" />
                    </svg>
                    Back
                </a>
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Payment Section -->
            <div class="lg:col-span-2">
                @if($isMidtransEnabled)

                <!-- Step 1: Select Payment Method -->
                <div x-show="step === 'select'" class="bg-white rounded-xl shadow-xl p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-gray-800">Pilih Metode Pembayaran</h2>
                            <p class="text-sm text-gray-500">Pilih metode yang Anda inginkan</p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <!-- QRIS -->
                        <button @click="selectedMethod = 'qris'" 
                            :class="selectedMethod === 'qris' ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-200' : 'border-gray-200 hover:border-blue-300 hover:bg-blue-50/50'"
                            class="w-full p-4 border-2 rounded-xl flex items-center gap-4 transition-all">
                            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h3v3h-3z"/>
                                </svg>
                            </div>
                            <div class="text-left">
                                <p class="font-semibold text-gray-800">QRIS</p>
                                <p class="text-sm text-gray-500">Scan QR code dengan e-wallet (GoPay, OVO, DANA, dll)</p>
                            </div>
                            <div x-show="selectedMethod === 'qris'" class="ml-auto">
                                <svg class="w-6 h-6 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            </div>
                        </button>

                        <!-- BCA VA -->
                        <button @click="selectedMethod = 'bca_va'"
                            :class="selectedMethod === 'bca_va' ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-200' : 'border-gray-200 hover:border-blue-300 hover:bg-blue-50/50'"
                            class="w-full p-4 border-2 rounded-xl flex items-center gap-4 transition-all">
                            <div class="w-12 h-12 bg-gradient-to-r from-blue-600 to-blue-800 rounded-lg flex items-center justify-center flex-shrink-0">
                                <span class="text-white font-bold text-xs">BCA</span>
                            </div>
                            <div class="text-left">
                                <p class="font-semibold text-gray-800">BCA Virtual Account</p>
                                <p class="text-sm text-gray-500">Transfer via ATM, Mobile Banking, atau Internet Banking BCA</p>
                            </div>
                            <div x-show="selectedMethod === 'bca_va'" class="ml-auto">
                                <svg class="w-6 h-6 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            </div>
                        </button>

                        <!-- BNI VA -->
                        <button @click="selectedMethod = 'bni_va'"
                            :class="selectedMethod === 'bni_va' ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-200' : 'border-gray-200 hover:border-blue-300 hover:bg-blue-50/50'"
                            class="w-full p-4 border-2 rounded-xl flex items-center gap-4 transition-all">
                            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-orange-700 rounded-lg flex items-center justify-center flex-shrink-0">
                                <span class="text-white font-bold text-xs">BNI</span>
                            </div>
                            <div class="text-left">
                                <p class="font-semibold text-gray-800">BNI Virtual Account</p>
                                <p class="text-sm text-gray-500">Transfer via ATM, Mobile Banking, atau Internet Banking BNI</p>
                            </div>
                            <div x-show="selectedMethod === 'bni_va'" class="ml-auto">
                                <svg class="w-6 h-6 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            </div>
                        </button>

                        <!-- BRI VA -->
                        <button @click="selectedMethod = 'bri_va'"
                            :class="selectedMethod === 'bri_va' ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-200' : 'border-gray-200 hover:border-blue-300 hover:bg-blue-50/50'"
                            class="w-full p-4 border-2 rounded-xl flex items-center gap-4 transition-all">
                            <div class="w-12 h-12 bg-gradient-to-r from-blue-700 to-blue-900 rounded-lg flex items-center justify-center flex-shrink-0">
                                <span class="text-white font-bold text-xs">BRI</span>
                            </div>
                            <div class="text-left">
                                <p class="font-semibold text-gray-800">BRI Virtual Account</p>
                                <p class="text-sm text-gray-500">Transfer via ATM, Mobile Banking, atau Internet Banking BRI</p>
                            </div>
                            <div x-show="selectedMethod === 'bri_va'" class="ml-auto">
                                <svg class="w-6 h-6 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            </div>
                        </button>
                    </div>

                    <!-- Pay Button -->
                    <button @click="processPayment()" :disabled="!selectedMethod || isLoading"
                        :class="selectedMethod ? 'bg-gradient-to-r from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600' : 'bg-gray-300 cursor-not-allowed'"
                        class="w-full mt-6 text-white py-4 rounded-xl font-bold text-lg shadow-lg transition flex items-center justify-center gap-2">
                        <template x-if="isLoading">
                            <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-white"></div>
                        </template>
                        <template x-if="!isLoading">
                            <span>Bayar Rp {{ number_format($booking->final_price ?? 0, 0, ',', '.') }}</span>
                        </template>
                    </button>

                    <div x-show="errorMessage" class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-sm text-red-700" x-text="errorMessage"></p>
                    </div>
                </div>

                <!-- Step 2: Show Payment Details (QR / VA) -->
                <div x-show="step === 'pay'" class="bg-white rounded-xl shadow-xl p-8">
                    <div class="text-center mb-6">
                        <h2 class="text-xl font-bold text-gray-800">Selesaikan Pembayaran</h2>
                        <p class="text-sm text-gray-500 mt-1">Bayar sebelum waktu habis</p>
                        <div x-show="paymentData.expiry_time" class="mt-2 text-sm text-orange-600 font-medium">
                            Batas waktu: <span x-text="paymentData.expiry_time"></span>
                        </div>
                    </div>

                    <!-- QRIS Display -->
                    <template x-if="paymentData.method === 'qris'">
                        <div class="text-center">
                            <div class="bg-white border-2 border-gray-200 rounded-xl p-6 inline-block mx-auto">
                                <img :src="paymentData.qr_url" alt="QRIS QR Code" class="w-64 h-64 mx-auto">
                            </div>
                            <p class="mt-4 text-sm text-gray-600">Scan QR code di atas menggunakan aplikasi e-wallet Anda</p>
                            <p class="text-xs text-gray-400 mt-1">GoPay, OVO, DANA, LinkAja, ShopeePay, dll</p>
                        </div>
                    </template>

                    <!-- VA Display -->
                    <template x-if="paymentData.method !== 'qris' && paymentData.va_number">
                        <div class="text-center">
                            <div class="bg-gray-50 border-2 border-gray-200 rounded-xl p-6 mx-auto max-w-md">
                                <p class="text-sm text-gray-500 mb-2">Nomor Virtual Account</p>
                                <div class="flex items-center justify-center gap-3">
                                    <span class="text-2xl font-mono font-bold text-gray-800 tracking-wider" x-text="paymentData.va_number"></span>
                                    <button @click="copyVA()" class="p-2 bg-blue-100 text-blue-600 rounded-lg hover:bg-blue-200 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                                            <path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/>
                                        </svg>
                                    </button>
                                </div>
                                <p x-show="copied" class="text-xs text-green-600 mt-2">Nomor VA berhasil disalin!</p>
                                <p class="text-sm text-gray-500 mt-3" x-text="'Bank: ' + paymentData.bank.toUpperCase()"></p>
                            </div>
                            <p class="mt-4 text-sm text-gray-600">Transfer ke nomor VA di atas melalui ATM, Mobile Banking, atau Internet Banking</p>
                        </div>
                    </template>

                    <!-- Mandiri VA Display -->
                    <template x-if="paymentData.method === 'mandiri_va'">
                        <div class="text-center">
                            <div class="bg-gray-50 border-2 border-gray-200 rounded-xl p-6 mx-auto max-w-md">
                                <p class="text-sm text-gray-500 mb-2">Biller Code</p>
                                <p class="text-xl font-mono font-bold text-gray-800" x-text="paymentData.biller_code"></p>
                                <p class="text-sm text-gray-500 mt-3 mb-2">Bill Key</p>
                                <div class="flex items-center justify-center gap-3">
                                    <span class="text-2xl font-mono font-bold text-gray-800 tracking-wider" x-text="paymentData.bill_key"></span>
                                    <button @click="copyBillKey()" class="p-2 bg-blue-100 text-blue-600 rounded-lg hover:bg-blue-200 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                                            <path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/>
                                        </svg>
                                    </button>
                                </div>
                                <p x-show="copied" class="text-xs text-green-600 mt-2">Berhasil disalin!</p>
                            </div>
                            <p class="mt-4 text-sm text-gray-600">Gunakan Biller Code dan Bill Key di atas untuk pembayaran via Mandiri</p>
                        </div>
                    </template>

                    <!-- Amount -->
                    <div class="mt-6 p-4 bg-blue-50 rounded-xl text-center">
                        <p class="text-sm text-blue-600">Total Pembayaran</p>
                        <p class="text-2xl font-bold text-blue-800">Rp {{ number_format($booking->final_price ?? 0, 0, ',', '.') }}</p>
                    </div>

                    <!-- Status Check -->
                    <div class="mt-6 text-center">
                        <div class="flex items-center justify-center gap-2 text-sm text-gray-500">
                            <div class="animate-pulse w-2 h-2 bg-green-500 rounded-full"></div>
                            <span>Menunggu pembayaran... Halaman akan otomatis redirect setelah pembayaran berhasil</span>
                        </div>
                    </div>

                    <!-- Back button -->
                    <button @click="step = 'select'; paymentData = {}" class="w-full mt-4 border-2 border-gray-200 text-gray-600 py-3 rounded-xl font-semibold hover:bg-gray-50 transition">
                        Pilih Metode Lain
                    </button>
                </div>

                @else
                <!-- Midtrans not configured -->
                <div class="bg-white rounded-xl shadow-xl border-pink-100 p-8 text-center">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-gray-800 mb-2">Payment Gateway Belum Dikonfigurasi</h2>
                    <p class="text-sm text-gray-500">Silakan hubungi admin untuk mengatur payment gateway.</p>
                </div>
                @endif
            </div>

            <!-- Booking Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-xl border-pink-100 p-6 sticky top-24 space-y-4">
                    <h3 class="text-lg font-bold text-gray-800 border-b pb-3">Booking Summary</h3>
                    
                    <div class="space-y-3">
                        <div class="p-3 bg-pink-50 rounded-lg">
                            <p class="text-xs text-pink-600 mb-1">Service</p>
                            <p class="font-semibold text-gray-800">{{ $booking->service->name ?? '-' }}</p>
                        </div>
                        <div class="p-3 bg-purple-50 rounded-lg">
                            <p class="text-xs text-purple-600 mb-1">Stylist</p>
                            <p class="font-semibold text-gray-800">{{ $booking->stylist }}</p>
                        </div>
                        <div class="p-3 bg-blue-50 rounded-lg">
                            <p class="text-xs text-blue-600 mb-1">Location</p>
                            <p class="font-semibold text-gray-800">{{ $booking->location === 'home' ? 'Home Service' : 'At Salon' }}</p>
                        </div>
                        <div class="p-3 bg-green-50 rounded-lg">
                            <p class="text-xs text-green-600 mb-1">Schedule</p>
                            <p class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($booking->date)->translatedFormat('l, d F Y') }}</p>
                            <p class="text-sm text-gray-600">{{ $booking->time }}</p>
                        </div>
                    </div>

                    <div class="border-t pt-4 space-y-2">
                        @if($booking->voucher_code)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Original Price</span>
                            <span>Rp {{ number_format($booking->original_price ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-green-600">
                            <span>Voucher ({{ $booking->voucher_code }})</span>
                            <span>- Rp {{ number_format($booking->voucher_discount ?? 0, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between items-center text-xl font-bold pt-2 border-t">
                            <span>Total</span>
                            <span class="text-pink-600">Rp {{ number_format($booking->final_price ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="text-sm text-gray-600 space-y-2 bg-gray-50 p-4 rounded-lg mt-4">
                        <p class="font-medium text-gray-800">Need help?</p>
                        <p>📞 WhatsApp: +62 896 6285 670</p>
                        <p>✉️ Email: info@celinebeauty.com</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function paymentPage() {
    return {
        step: 'select',
        selectedMethod: '',
        isLoading: false,
        errorMessage: '',
        paymentData: {},
        copied: false,
        pollInterval: null,

        async processPayment() {
            if (!this.selectedMethod) return;
            this.isLoading = true;
            this.errorMessage = '';

            try {
                const response = await fetch('/payment/midtrans/charge/{{ $booking->id }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({ payment_method: this.selectedMethod })
                });

                const result = await response.json();

                if (result.success) {
                    this.paymentData = result.data;
                    this.step = 'pay';
                    this.startPolling();
                } else {
                    this.errorMessage = result.error || 'Gagal memproses pembayaran. Silakan coba lagi.';
                }
            } catch (error) {
                this.errorMessage = 'Terjadi kesalahan. Silakan coba lagi.';
            } finally {
                this.isLoading = false;
            }
        },

        startPolling() {
            this.pollInterval = setInterval(async () => {
                try {
                    const response = await fetch('/payment/midtrans/status/{{ $booking->id }}');
                    const data = await response.json();
                    if (data.status === 'paid') {
                        clearInterval(this.pollInterval);
                        window.location.href = '/success/{{ $booking->id }}';
                    } else if (data.status === 'failed') {
                        clearInterval(this.pollInterval);
                        this.step = 'select';
                        this.errorMessage = 'Pembayaran gagal atau expired. Silakan coba lagi.';
                    }
                } catch (e) {}
            }, 5000); // Check every 5 seconds
        },

        copyVA() {
            navigator.clipboard.writeText(this.paymentData.va_number);
            this.copied = true;
            setTimeout(() => this.copied = false, 3000);
        },

        copyBillKey() {
            navigator.clipboard.writeText(this.paymentData.bill_key);
            this.copied = true;
            setTimeout(() => this.copied = false, 3000);
        },

        destroy() {
            if (this.pollInterval) clearInterval(this.pollInterval);
        }
    }
}
</script>
@endsection
