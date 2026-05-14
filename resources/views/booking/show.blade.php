<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Booking Details - Celine Beauty</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite('resources/css/app.css')
    @else
        <link rel="stylesheet" href="{{ asset('build/assets/css-CvhOIRu0.css') }}">
    @endif
    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .animate-fade-in {
            animation: fade-in 0.7s cubic-bezier(.4, 0, .2, 1) both;
        }
    </style>
</head>

<body class="font-sans min-h-screen bg-gradient-to-br from-rose-50 via-pink-50 to-purple-50 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="/dashboard" class="inline-flex items-center gap-2 mb-6 text-pink-600 hover:underline">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M15 19l-7-7 7-7" />
            </svg>
            Back to Dashboard
        </a>
        <div class="bg-white/95 rounded-2xl shadow-2xl p-8 animate-fade-in">
            <h1
                class="text-2xl font-bold mb-8 bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                Booking Details</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">
                <div class="flex items-center gap-2 md:col-span-2">
                    <span class="text-gray-500"><svg class="h-4 w-4" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <rect x="4" y="4" width="16" height="16" rx="2" />
                        </svg></span>
                    <span class="font-semibold">Booking ID:</span>
                    <span
                        class="inline-block bg-gradient-to-r from-pink-100 to-purple-100 px-3 py-1 rounded-full text-xs font-semibold text-pink-600">{{ $booking->id }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-pink-500"><svg class="h-4 w-4" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path d="M12 4v16m8-8H4" />
                        </svg></span>
                    <span class="font-semibold">Service:</span>
                    <span class="text-pink-600 font-bold">{{ $booking->service->name ?? '-' }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-purple-500"><svg class="h-4 w-4" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" />
                        </svg></span>
                    <span class="font-semibold">Date:</span>
                    <span>{{ $booking->date }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-pink-400"><svg class="h-4 w-4" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path d="M12 4v16m8-8H4" />
                        </svg></span>
                    <span class="font-semibold">Time:</span>
                    <span>{{ $booking->time }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-yellow-500"><svg class="h-4 w-4" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M8 12h8" />
                            <path d="M12 8v8" />
                        </svg></span>
                    <span class="font-semibold">Stylist:</span>
                    <span>{{ $booking->stylist }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-blue-500"><svg class="h-4 w-4" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path d="M3 21v-4a2 2 0 012-2h14a2 2 0 012 2v4" />
                        </svg></span>
                    <span class="font-semibold">Location:</span>
                    <span class="capitalize">{{ $booking->location }}</span>
                </div>
                <div class="flex items-center gap-2 md:col-span-2">
                    <span class="text-indigo-500"><svg class="h-4 w-4" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                            <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg></span>
                    <span class="font-semibold">Home Address:</span>
                    @if ($booking->location === 'home')
                        @if ($booking->home_address)
                            <span class="text-blue-700">{{ $booking->home_address }}</span>
                        @else
                            <span class="text-gray-400 italic">No address provided</span>
                        @endif
                    @else
                        <span class="text-gray-400 italic">-</span>
                    @endif
                </div>
                <div class="flex items-center gap-2 md:col-span-2">
                    <span class="text-gray-500"><svg class="h-4 w-4" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path d="M12 20h.01" />
                        </svg></span>
                    <span class="font-semibold">Notes:</span>
                    <span>{{ $booking->notes ?? '-' }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-green-500"><svg class="h-4 w-4" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M9 12l2 2 4-4" />
                        </svg></span>
                    <span class="font-semibold">Status:</span>
                    <span
                        class="inline-block bg-gradient-to-r from-pink-100 to-purple-100 px-3 py-1 rounded-full text-xs font-semibold">{{ ucfirst($booking->status) }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-yellow-500"><svg class="h-4 w-4" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M8 12h8" />
                            <path d="M12 8v8" />
                        </svg></span>
                    <span class="font-semibold">Payment Status:</span>
                    <span
                        class="inline-block bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-semibold">{{ ucfirst($booking->payment_status) }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-indigo-500"><svg class="h-4 w-4" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <rect x="4" y="4" width="16" height="16" rx="2" />
                        </svg></span>
                    <span class="font-semibold">Payment Method:</span>
                    @if ($booking->payment_method)
                        <span
                            class="inline-block bg-pink-100 text-pink-600 px-3 py-1 rounded-full text-xs font-semibold">{{ ucfirst($booking->payment_method) }}</span>
                    @else
                        <span class="text-gray-400">-</span>
                    @endif
                </div>
                <div class="flex items-center gap-2 md:col-span-2">
                    <span class="text-blue-500"><svg class="h-4 w-4" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5-5 5 5M12 15V3" />
                        </svg></span>
                    <span class="font-semibold">Payment Proof:</span>
                    @if ($booking->payment_proof)
                        <a href="{{ asset('storage/' . $booking->payment_proof) }}" target="_blank"
                            class="inline-block bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold hover:bg-blue-200 transition">View</a>
                    @else
                        <span class="text-gray-400">No payment proof uploaded.</span>
                    @endif
                </div>
            </div>
            <div class="my-6 border-t border-pink-100"></div>

            <!-- Service Location Info -->
            <div class="bg-blue-50 rounded-lg p-6 border border-blue-200">
                <h3 class="text-lg font-semibold text-blue-800 mb-4 flex items-center gap-2">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                        <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    @if ($booking->location === 'salon')
                        At Salon
                    @else
                        Home Service
                    @endif
                </h3>

                @if ($booking->location === 'salon')
                    <p class="text-blue-700 font-medium">
                        {{ $settings['site_address'] ?? 'Jl. Sudirman No. 123, Jakarta Pusat' }}</p>
                @else
                    <p class="text-blue-700 font-medium">{{ $booking->home_address ?: 'Address not provided' }}</p>
                @endif
            </div>

            <!-- Payment Summary -->
            <div class="bg-gradient-to-r from-pink-50 to-purple-50 rounded-lg p-6 border border-pink-200">
                <h3 class="text-lg font-semibold text-pink-800 mb-4">Payment Summary</h3>

                <div class="space-y-3">
                    @if ($booking->original_price && $booking->voucher_discount > 0)
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Service Price:</span>
                            <span class="text-gray-600">Rp
                                {{ number_format($booking->original_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center text-green-600">
                            <span>Voucher Discount ({{ $booking->voucher_code }}):</span>
                            <span>-Rp {{ number_format($booking->voucher_discount, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t border-pink-200 pt-2">
                            <div class="flex justify-between items-center text-xl font-bold text-pink-600">
                                <span>Total:</span>
                                <span>Rp {{ number_format($booking->final_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @else
                        <div class="flex justify-between items-center text-xl font-bold text-pink-600">
                            <span>Total:</span>
                            <span>Rp
                                {{ number_format($booking->final_price ?: ($booking->service ? ($booking->location === 'home' ? $booking->service->home_price : $booking->service->price) : 0), 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Need Help Section -->
            <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Need help?</h3>
                <div class="space-y-3 text-sm text-gray-600">
                    <div class="flex items-center gap-3">
                        <svg class="h-4 w-4 text-pink-500" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>Call: {{ $settings['site_phone'] ?? '+62 21 1234 5678' }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <svg class="h-4 w-4 text-green-500" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <span>WhatsApp: {{ $settings['site_phone'] ?? '+62 812 3456 7890' }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <svg class="h-4 w-4 text-blue-500" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 8l7.89 7.89a2 2 0 002.83 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>Email: {{ $settings['site_email'] ?? 'info@celinebeauty.com' }}</span>
                    </div>
                </div>
            </div>

            <div class="my-6 border-t border-pink-100"></div>
            <div class="mt-8 flex justify-end">
                <a href="/dashboard"
                    class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-6 py-2 rounded-lg font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition">Back
                    to My Bookings</a>
            </div>
        </div>
    </div>
</body>

</html>
