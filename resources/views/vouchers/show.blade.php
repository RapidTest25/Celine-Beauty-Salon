@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-pink-50 via-purple-50 to-indigo-50 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Back Button -->
            <div class="mb-8">
                <a href="{{ route('vouchers.index') }}"
                    class="inline-flex items-center gap-2 text-gray-600 hover:text-pink-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Back to Vouchers
                </a>
            </div>

            <!-- Voucher Detail Card -->
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
                <!-- Header -->
                <div
                    class="relative bg-gradient-to-r {{ $voucher->type === 'percentage' ? 'from-blue-500 to-blue-600' : 'from-green-500 to-green-600' }} px-8 py-12 text-white">
                    <!-- Background Pattern -->
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute top-0 left-0 w-40 h-40 bg-white rounded-full -translate-x-20 -translate-y-20">
                        </div>
                        <div class="absolute top-0 right-0 w-32 h-32 bg-white rounded-full translate-x-16 -translate-y-16">
                        </div>
                        <div
                            class="absolute bottom-0 left-0 w-24 h-24 bg-white rounded-full -translate-x-12 translate-y-12">
                        </div>
                        <div
                            class="absolute bottom-0 right-0 w-36 h-36 bg-white rounded-full translate-x-18 translate-y-18">
                        </div>
                    </div>

                    <div class="relative z-10 text-center">
                        <div class="mb-4">
                            <span
                                class="bg-white bg-opacity-20 px-4 py-2 rounded-full text-sm font-semibold uppercase tracking-wide">
                                {{ ucfirst($voucher->type) }} Discount
                            </span>
                        </div>

                        <h1 class="text-4xl font-bold mb-4">{{ $voucher->name }}</h1>
                        <div class="text-6xl font-black mb-4">{{ $voucher->formatted_discount }}</div>

                        @if ($voucher->min_amount > 0)
                            <p class="text-xl opacity-90">
                                Minimum spend: Rp {{ number_format($voucher->min_amount, 0, ',', '.') }}
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Body -->
                <div class="p-8">
                    @if ($voucher->description)
                        <div class="mb-8">
                            <h3 class="text-xl font-semibold text-gray-900 mb-3">Description</h3>
                            <p class="text-gray-600 leading-relaxed text-lg">{{ $voucher->description }}</p>
                        </div>
                    @endif

                    <!-- Voucher Code Section -->
                    <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-2xl p-8 mb-8">
                        <div class="text-center">
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Your Voucher Code</h3>
                            <div class="bg-white rounded-xl p-6 shadow-inner mb-4">
                                <div class="text-3xl font-bold font-mono text-gray-900 mb-2">{{ $voucher->code }}</div>
                                <p class="text-sm text-gray-500">Click to copy this code</p>
                            </div>
                            <button onclick="copyVoucherCode('{{ $voucher->code }}')"
                                class="bg-gradient-to-r from-pink-500 to-purple-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-pink-600 hover:to-purple-700 transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:ring-offset-2">
                                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                                Copy Code
                            </button>
                        </div>
                    </div>

                    <!-- Voucher Info -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-blue-50 rounded-xl p-6 text-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-1">Valid Until</h4>
                            <p class="text-blue-600 font-medium">
                                {{ \Carbon\Carbon::parse($voucher->valid_until)->format('d M Y') }}</p>
                        </div>

                        @if ($voucher->usage_limit)
                            <div class="bg-green-50 rounded-xl p-6 text-center">
                                <div
                                    class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-900 mb-1">Uses Left</h4>
                                <p class="text-green-600 font-medium">{{ $voucher->usage_limit - $voucher->used_count }}
                                </p>
                            </div>
                        @endif

                        <div class="bg-purple-50 rounded-xl p-6 text-center">
                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 713 12V7a4 4 0 714-4z" />
                                </svg>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-1">Discount Type</h4>
                            <p class="text-purple-600 font-medium">{{ ucfirst($voucher->type) }}</p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('booking.create', ['voucher' => $voucher->code]) }}"
                            class="flex-1 bg-gradient-to-r from-pink-500 to-purple-600 text-white text-center py-4 px-6 rounded-xl font-semibold text-lg hover:from-pink-600 hover:to-purple-700 transition-all transform hover:scale-105">
                            Use This Voucher Now
                        </a>
                        <a href="{{ route('vouchers.index') }}"
                            class="flex-1 sm:flex-none border-2 border-gray-200 text-gray-700 text-center py-4 px-6 rounded-xl font-semibold hover:border-pink-300 hover:text-pink-600 transition-all">
                            Browse More Vouchers
                        </a>
                    </div>
                </div>
            </div>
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
