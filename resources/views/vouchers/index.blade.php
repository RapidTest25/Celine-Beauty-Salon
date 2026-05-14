@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-pink-50 via-purple-50 to-indigo-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-gray-900 mb-4">
                    🎫 Special Vouchers
                </h1>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Dapatkan diskon menarik untuk layanan salon terbaik kami. Pilih voucher favorit Anda dan nikmati
                    pengalaman salon yang menakjubkan!
                </p>
            </div>

            @if ($vouchers->count() > 0)
                <!-- Voucher Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($vouchers as $voucher)
                        <div class="group relative">
                            <!-- Voucher Card -->
                            <div
                                class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 transform transition-all duration-300 group-hover:scale-105 group-hover:shadow-2xl">
                                <!-- Card Header -->
                                <div
                                    class="relative bg-gradient-to-r {{ $voucher->type === 'percentage' ? 'from-blue-500 to-blue-600' : 'from-green-500 to-green-600' }} px-6 py-8 text-white">
                                    <!-- Decoration -->
                                    <div
                                        class="absolute top-0 right-0 w-20 h-20 bg-white bg-opacity-10 rounded-full -translate-y-10 translate-x-10">
                                    </div>
                                    <div
                                        class="absolute bottom-0 left-0 w-16 h-16 bg-white bg-opacity-10 rounded-full translate-y-8 -translate-x-8">
                                    </div>

                                    <div class="relative z-10">
                                        <div class="flex items-center justify-between mb-4">
                                            <div class="bg-white bg-opacity-20 px-3 py-1 rounded-full">
                                                <span class="text-xs font-semibold uppercase tracking-wide">
                                                    {{ ucfirst($voucher->type) }} Discount
                                                </span>
                                            </div>
                                            @if ($voucher->usage_limit)
                                                <div class="bg-white bg-opacity-20 px-3 py-1 rounded-full">
                                                    <span class="text-xs font-semibold">
                                                        {{ $voucher->usage_limit - $voucher->used_count }} left
                                                    </span>
                                                </div>
                                            @endif
                                        </div>

                                        <h3 class="text-2xl font-bold mb-2">{{ $voucher->name }}</h3>
                                        <div class="text-4xl font-black mb-2">{{ $voucher->formatted_discount }}</div>

                                        @if ($voucher->min_amount > 0)
                                            <p class="text-sm opacity-90">
                                                Min. belanja Rp {{ number_format($voucher->min_amount, 0, ',', '.') }}
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Card Body -->
                                <div class="p-6">
                                    @if ($voucher->description)
                                        <p class="text-gray-600 mb-6 leading-relaxed">{{ $voucher->description }}</p>
                                    @endif

                                    <!-- Voucher Code -->
                                    <div class="bg-gray-50 rounded-xl p-4 mb-6">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="text-xs text-gray-500 mb-1">Voucher Code</p>
                                                <p class="text-xl font-bold font-mono text-gray-900">{{ $voucher->code }}
                                                </p>
                                            </div>
                                            <button onclick="copyVoucherCode('{{ $voucher->code }}')"
                                                class="bg-gradient-to-r from-pink-500 to-purple-600 text-white px-4 py-2 rounded-lg hover:from-pink-600 hover:to-purple-700 transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:ring-offset-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Voucher Info -->
                                    <div class="space-y-3 mb-6">
                                        <div class="flex items-center justify-between text-sm">
                                            <span class="text-gray-500">Valid Until:</span>
                                            <span class="font-semibold text-gray-900">
                                                {{ \Carbon\Carbon::parse($voucher->valid_until)->format('d M Y') }}
                                            </span>
                                        </div>

                                        @if ($voucher->usage_limit)
                                            <div class="flex items-center justify-between text-sm">
                                                <span class="text-gray-500">Usage:</span>
                                                <span class="font-semibold text-gray-900">
                                                    {{ $voucher->used_count }}/{{ $voucher->usage_limit }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="flex space-x-3">
                                        <a href="{{ route('booking.create', ['voucher' => $voucher->code]) }}"
                                            class="flex-1 bg-gradient-to-r from-pink-500 to-purple-600 text-white text-center py-3 px-4 rounded-xl font-semibold hover:from-pink-600 hover:to-purple-700 transition-all transform hover:scale-105">
                                            Use Now
                                        </a>
                                        <a href="{{ route('vouchers.show', $voucher) }}"
                                            class="px-4 py-3 border-2 border-gray-200 text-gray-700 rounded-xl hover:border-pink-300 hover:text-pink-600 transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-16">
                    <div class="bg-white rounded-2xl shadow-xl p-12 max-w-md mx-auto">
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 713 12V7a4 4 0 714-4z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-3">No Vouchers Available</h3>
                        <p class="text-gray-600 mb-6">Maaf, saat ini tidak ada voucher yang tersedia. Silakan cek kembali
                            nanti!</p>
                        <a href="{{ route('home') }}"
                            class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-500 to-purple-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-pink-600 hover:to-purple-700 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Back to Home
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast"
        class="fixed top-4 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg transform translate-x-full transition-transform duration-300">
        <div class="flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span id="toast-message">Voucher code copied!</span>
        </div>
    </div>

    <script>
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
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toast-message');

            toastMessage.textContent = message;
            toast.classList.remove('translate-x-full');

            setTimeout(() => {
                toast.classList.add('translate-x-full');
            }, 3000);
        }
    </script>
@endsection
