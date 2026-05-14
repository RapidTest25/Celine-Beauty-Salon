<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Payment - Celine Beauty</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite('resources/css/app.css')
    @else
        <link rel="stylesheet" href="{{ asset('build/assets/css-CvhOIRu0.css') }}">
    @endif
</head>

<body class="font-sans bg-gradient-to-br from-rose-50 via-pink-50 to-purple-50 min-h-screen">
    <div class="min-h-screen py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8" x-data="paymentForm()">
            <!-- Header -->
            <header class="bg-white/95 backdrop-blur-sm shadow-sm border-b sticky top-0 z-40 mb-8 rounded-xl">
                <div class="flex justify-between items-center h-16 px-4">
                    <div class="flex items-center space-x-3 flex-shrink-0">
                        <img src="{{ asset('assets/images/logo-celine.png') }}" alt="Celine Beauty Logo"
                            class="h-10 w-auto rounded-lg shadow-sm">
                        <div>
                            <h1
                                class="text-lg md:text-xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent whitespace-nowrap">
                                Payment</h1>
                            <p class="text-xs text-gray-500 whitespace-nowrap">Complete your booking</p>
                        </div>
                    </div>
                    <a href="/booking/create"
                        class="border-pink-200 text-pink-600 hover:bg-pink-50 bg-transparent border px-3 py-2 rounded-lg font-semibold flex items-center gap-2 text-sm md:text-base whitespace-nowrap">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M15 19l-7-7 7-7" />
                        </svg>
                        Back to Booking
                    </a>
                </div>
            </header>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Payment Form -->
                <div class="lg:col-span-2">
                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ url('/payment/' . $booking->id) }}" enctype="multipart/form-data"
                        class="space-y-8 bg-white rounded-xl shadow-xl border-pink-100 p-8">
                        @csrf
                        <!-- Payment Method Selection -->
                        <div class="space-y-4">
                            <label class="text-base font-medium">Select Payment Method *</label>
                            @if ($paymentMethods && count($paymentMethods))
                                <div x-data="{ selected: '', methods: @json($paymentMethods) }">
                                    <div class="flex flex-col gap-3">
                                        @foreach ($paymentMethods as $method)
                                            <label
                                                class="flex items-center space-x-3 p-4 border border-pink-200 rounded-lg hover:bg-pink-50 cursor-pointer w-full">
                                                <input type="radio" name="payment_method" value="{{ $method->id }}"
                                                    x-model="selected" class="accent-pink-500" required>
                                                <div
                                                    class="w-12 h-12 bg-gradient-to-r from-pink-500 to-purple-600 rounded-lg flex items-center justify-center">
                                                    @if ($method->icon === 'bca')
                                                        <svg class="h-6 w-6 text-white" fill="none"
                                                            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <rect x="2" y="7" width="20" height="14"
                                                                rx="2" />
                                                            <path d="M16 3v4" />
                                                            <path d="M8 3v4" />
                                                        </svg>
                                                    @elseif($method->icon === 'dana')
                                                        <svg class="h-6 w-6 text-white" fill="none"
                                                            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <circle cx="12" cy="12" r="10" />
                                                            <path d="M8 12h8" />
                                                            <path d="M12 8v8" />
                                                        </svg>
                                                    @elseif($method->icon === 'qris')
                                                        <svg class="h-6 w-6 text-white" fill="none"
                                                            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <rect x="4" y="4" width="16" height="16"
                                                                rx="2" />
                                                            <path
                                                                d="M8 2v4M16 2v4M2 8h4M2 16h4M20 8h4M20 16h4M8 20v4M16 20v4" />
                                                        </svg>
                                                    @endif
                                                </div>
                                                <p class="font-medium">{{ $method->name }}</p>
                                            </label>
                                        @endforeach
                                    </div>
                                    <div
                                        class="mt-4 p-6 bg-gradient-to-r from-pink-50 to-purple-50 rounded-lg border border-pink-200">
                                        <h3 class="font-semibold text-lg mb-4 text-gray-800">Payment Details</h3>
                                        <template x-for="m in methods" :key="m.id">
                                            <div x-show="selected == String(m.id)">
                                                <template x-if="m.qr_code">
                                                    <div class="text-center mb-4">
                                                        <div class="bg-white p-4 rounded-lg inline-block mb-4">
                                                            <img :src="'/storage/' + m.qr_code" alt="QRIS Code"
                                                                class="w-48 h-48 mx-auto" />
                                                        </div>
                                                        <p class="text-sm text-gray-600">Scan this QR code with your
                                                            banking app</p>
                                                    </div>
                                                </template>
                                                <template x-if="m.account_number">
                                                    <div class="mb-2">
                                                        <label class="text-sm font-medium text-gray-600">Account
                                                            Number</label>
                                                        <div class="flex items-center space-x-2 mt-1">
                                                            <input :value="m.account_number" readonly
                                                                class="bg-white border-pink-200 rounded px-2 py-1">
                                                            <button type="button"
                                                                @click="navigator.clipboard.writeText(m.account_number)"
                                                                class="border-pink-200 text-pink-600 hover:bg-pink-50 border px-2 py-1 rounded">Copy</button>
                                                        </div>
                                                    </div>
                                                </template>
                                                <template x-if="m.account_name">
                                                    <div class="mb-2">
                                                        <label class="text-sm font-medium text-gray-600">Account
                                                            Name</label>
                                                        <input :value="m.account_name" readonly
                                                            class="bg-white border-pink-200 rounded px-2 py-1 mt-1">
                                                    </div>
                                                </template>
                                                <div class="mb-2">
                                                    <label class="text-sm font-medium text-gray-600">Amount</label>
                                                    @php
                                                        $isHome = $booking->location === 'home';
                                                        $price =
                                                            $booking->final_price ??
                                                            ($isHome && $booking->service->home_price
                                                                ? $booking->service->home_price
                                                                : $booking->service->price);
                                                    @endphp
                                                    <input
                                                        :value="'Rp ' + ({{ $booking->final_price ?? 0 }}).toLocaleString(
                                                            'id-ID')"
                                                        readonly
                                                        class="bg-white border-pink-200 rounded px-2 py-1 mt-1 font-bold text-pink-600">
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            @else
                                <div class="text-red-500">No payment methods available.</div>
                            @endif
                        </div>
                        <!-- File Upload -->
                        <div class="space-y-4 mt-4">
                            <label class="text-base font-medium">Upload Payment Proof *</label>
                            <div
                                class="border-2 border-dashed border-pink-200 rounded-lg p-8 text-center hover:border-pink-300 transition-colors">
                                <input type="file" accept="image/*" name="payment_proof" required class="hidden"
                                    id="payment-proof" @change="handleFileUpload($event)">
                                <label for="payment-proof" class="cursor-pointer">
                                    <svg class="h-12 w-12 text-pink-400 mx-auto mb-4" fill="none"
                                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5-5 5 5M12 15V3" />
                                    </svg>
                                    <p class="text-lg font-medium text-gray-700 mb-2">Click to upload payment proof</p>
                                    <p class="text-sm text-gray-500">Upload screenshot or photo of your payment (Max
                                        5MB)</p>
                                </label>
                            </div>
                            <template x-if="paymentProofUrl">
                                <img :src="paymentProofUrl"
                                    class="mx-auto mt-2 rounded shadow w-40 h-40 object-contain" />
                            </template>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mt-4">
                            <div class="flex items-start space-x-3">
                                <svg class="h-5 w-5 text-yellow-600 mt-0.5" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M8 12h8" />
                                    <path d="M12 8v8" />
                                </svg>
                                <div>
                                    <p class="text-sm font-medium text-yellow-800">Payment Instructions</p>
                                    <ul class="text-sm text-yellow-700 mt-2 space-y-1">
                                        <li>• Make payment to the account details above</li>
                                        <li>• Upload clear screenshot/photo of payment proof</li>
                                        <li>• We'll verify your payment within 1-2 hours</li>
                                        <li>• You'll receive confirmation via email/WhatsApp</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <button type="submit"
                            class="w-full bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 py-3 text-lg text-white font-semibold rounded-lg mt-4">
                            Complete Booking
                        </button>
                    </form>
                </div>
                <!-- Booking Summary -->
                <div class="lg:col-span-1">
                    <div class="sticky top-24 bg-white rounded-xl shadow-xl border-pink-100 p-8 space-y-6">
                        <div
                            class="flex items-center space-x-3 p-4 bg-gradient-to-r from-pink-50 to-purple-50 rounded-lg border border-pink-100">
                            <div
                                class="w-10 h-10 bg-gradient-to-r from-pink-500 to-purple-600 rounded-full flex items-center justify-center">
                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M5.121 17.804A9 9 0 1112 21a9 9 0 01-6.879-3.196z" />
                                    <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-medium">
                                    {{ $booking && $booking->user ? $booking->user->name : 'Customer' }}</p>
                                <p class="text-sm text-gray-600">
                                    {{ $booking && $booking->user ? $booking->user->email : '-' }}</p>
                            </div>
                        </div>
                        @if ($booking && $booking->service)
                            <div class="space-y-3">
                                <div>
                                    <p class="font-medium text-lg">{{ $booking->service->name }}</p>
                                    <span
                                        class="text-xs bg-pink-100 text-pink-600 px-2 py-1 rounded mt-1">{{ $booking->service->category }}</span>
                                </div>
                                <div class="flex items-center justify-between text-sm bg-gray-50 p-3 rounded-lg">
                                    <div class="flex items-center text-gray-600">
                                        <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor"
                                            stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M12 8v4l3 3" />
                                            <circle cx="12" cy="12" r="10" />
                                        </svg>
                                        {{ $booking->service->duration }} minutes
                                    </div>
                                    <div class="font-medium text-pink-600">Rp
                                        {{ number_format($booking->final_price ?? $price, 0, ',', '.') }}</div>
                                </div>

                                @if ($booking->voucher_code)
                                    <div class="border-t pt-3 space-y-2">
                                        <div class="flex items-center justify-between text-sm">
                                            <span class="text-gray-600">Original Price</span>
                                            <span class="text-gray-600">Rp
                                                {{ number_format($booking->original_price ?? $price, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex items-center justify-between text-sm">
                                            <span class="text-green-600 flex items-center">
                                                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor"
                                                    stroke-width="2" viewBox="0 0 24 24">
                                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                Voucher ({{ $booking->voucher_code }})
                                            </span>
                                            <span class="text-green-600 font-medium">-Rp
                                                {{ number_format($booking->voucher_discount, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif
                        @if ($booking)
                            <div class="p-4 bg-blue-50 rounded-lg border border-blue-100">
                                <div class="flex items-center space-x-2 mb-2">
                                    @if ($booking->location === 'home')
                                        <svg class="h-4 w-4 text-blue-600" fill="none" stroke="currentColor"
                                            stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M3 21v-4a2 2 0 012-2h14a2 2 0 012 2v4" />
                                            <path d="M16 3.13a4 4 0 010 7.75" />
                                        </svg>
                                    @else
                                        <svg class="h-4 w-4 text-blue-600" fill="none" stroke="currentColor"
                                            stroke-width="2" viewBox="0 0 24 24">
                                            <path
                                                d="M3 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm0 10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2v-2zm10-10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zm0 10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                        </svg>
                                    @endif
                                    <p class="text-sm font-medium text-blue-800">
                                        {{ $booking->location === 'home' ? 'Home Service' : 'At Salon' }}</p>
                                </div>
                                @if ($isHome)
                                    <span>{{ $booking->home_address }}</span>
                                @else
                                    <span>Jl. Sudirman No. 123, Jakarta Pusat</span>
                                @endif
                            </div>
                            <div class="p-4 bg-purple-50 rounded-lg border border-purple-100">
                                <p class="text-sm text-purple-600 mb-1">Your Stylist</p>
                                <p class="font-medium text-purple-800">{{ $booking->stylist }}</p>
                            </div>
                            <div class="p-4 bg-pink-50 rounded-lg border border-pink-100">
                                <p class="text-sm text-pink-600 mb-1">Appointment</p>
                                <p class="font-medium text-pink-800">
                                    {{ \Carbon\Carbon::parse($booking->date)->translatedFormat('l, F d, Y') }}</p>
                                <p class="font-medium text-pink-800">{{ $booking->time }}</p>
                            </div>
                            @if ($booking->notes)
                                <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                                    <p class="text-sm text-gray-600 mb-1">Notes</p>
                                    <p class="text-sm text-gray-800">{{ $booking->notes }}</p>
                                </div>
                            @endif
                            <div class="border-t pt-4">
                                <div class="flex justify-between items-center text-xl font-bold">
                                    <span>Total Payment</span>
                                    <span class="text-pink-600">Rp
                                        {{ number_format($booking->final_price ?? $price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @endif
                        <div class="text-sm text-gray-600 space-y-2 bg-gray-50 p-4 rounded-lg">
                            <p class="font-medium text-gray-800">Need help?</p>
                            <p>📞 Call: +62 21 1234 5678</p>
                            <p>💬 WhatsApp: +62 812 3456 7890</p>
                            <p>✉️ Email: info@celinebeauty.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        function paymentForm() {
            return {
                selected: '',
                methods: @json($paymentMethods),
                booking: @json($booking),
                paymentProofUrl: '',
                handleFileUpload(e) {
                    const file = e.target.files[0];
                    if (file && file.type.startsWith('image/')) {
                        this.paymentProofUrl = URL.createObjectURL(file);
                    }
                }
            }
        }
    </script>
</body>

</html>
