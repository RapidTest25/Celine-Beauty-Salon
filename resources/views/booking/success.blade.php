<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Booking Success - Celine Beauty</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite('resources/css/app.css')
    @else
        <link rel="stylesheet" href="{{ asset('build/assets/css-CvhOIRu0.css') }}">
    @endif
</head>

<body class="min-h-screen bg-gradient-to-br from-rose-50 via-pink-50 to-purple-50 flex items-center justify-center p-4">
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-xl border-pink-100">
        <div class="text-center pb-8 pt-8 px-8">
            <div class="flex items-center justify-center space-x-3 mb-6">
                <img src="{{ asset('assets/images/logo-celine.png') }}" alt="Celine Beauty Logo"
                    class="h-12 w-auto rounded-xl shadow-lg">
                <div>
                    <h1
                        class="text-2xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                        Celine Beauty</h1>
                    <p class="text-xs text-gray-500">Professional Beauty Services</p>
                </div>
            </div>
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="h-12 w-12 text-green-600" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M9 12l2 2 4-4" />
                </svg>
            </div>
            <div class="text-3xl text-gray-900 mb-4 font-bold">Booking Confirmed!</div>
            <p class="text-gray-600 text-lg mb-4">Thank you for choosing Celine Beauty. Your appointment has been
                successfully booked.</p>
            @if (session('success'))
                <div class="text-green-600 font-semibold mb-2">{{ session('success') }}</div>
            @endif
            @if (isset($booking))
                <div class="bg-white/90 shadow-2xl border border-pink-100 rounded-2xl p-8 mb-8 animate-fade-in">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">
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
                            <span>{{ $booking->date ?? '-' }} {{ $booking->time ?? '' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-blue-500"><svg class="h-4 w-4" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M3 21v-4a2 2 0 012-2h14a2 2 0 012 2v4" />
                                </svg></span>
                            <span class="font-semibold">Location:</span>
                            <span class="capitalize">{{ $booking->location ?? '-' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-yellow-500"><svg class="h-4 w-4" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M8 12h8" />
                                    <path d="M12 8v8" />
                                </svg></span>
                            <span class="font-semibold">Stylist:</span>
                            <span>{{ $booking->stylist ?? '-' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-indigo-500"><svg class="h-4 w-4" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="4" y="4" width="16" height="16" rx="2" />
                                </svg></span>
                            <span class="font-semibold">Payment Method:</span>
                            @if ($booking->payment_method)
                                <span
                                    class="inline-block bg-gradient-to-r from-pink-400 to-purple-400 text-white px-3 py-1 rounded-full text-xs font-semibold shadow">{{ ucfirst($booking->payment_method) }}</span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-green-500"><svg class="h-4 w-4" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M9 12l2 2 4-4" />
                                </svg></span>
                            <span class="font-semibold">Payment Status:</span>
                            @if ($booking->payment_status === 'pending')
                                <span
                                    class="inline-flex items-center bg-yellow-100 text-yellow-800 px-4 py-1 rounded-full text-sm font-semibold gap-1 shadow-sm">
                                    <svg class="h-4 w-4 text-yellow-500" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10" />
                                        <path d="M8 12h8" />
                                        <path d="M12 8v8" />
                                    </svg>
                                    Pending Confirmation
                                </span>
                            @elseif($booking->payment_status === 'paid')
                                <span
                                    class="inline-flex items-center bg-green-100 text-green-800 px-4 py-1 rounded-full text-sm font-semibold gap-1 shadow-sm">
                                    <svg class="h-4 w-4 text-green-500" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10" />
                                        <path d="M9 12l2 2 4-4" />
                                    </svg>
                                    Paid
                                </span>
                            @else
                                <span
                                    class="inline-block bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-xs font-semibold">{{ ucfirst($booking->payment_status) }}</span>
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
                                <span class="text-gray-400">-</span>
                            @endif
                        </div>
                    </div>
                    <div class="my-6 border-t border-pink-100"></div>
                    @if ($booking->payment_status === 'pending')
                        <div
                            class="mt-6 p-3 bg-yellow-50 border border-yellow-200 rounded text-yellow-800 text-sm flex items-center gap-2">
                            <svg class="h-5 w-5 text-yellow-500" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M8 12h8" />
                                <path d="M12 8v8" />
                            </svg>
                            Your payment proof has been received. Please wait, admin will confirm your payment within a
                            few hours.
                        </div>
                    @elseif($booking->payment_status === 'paid')
                        <div
                            class="mt-6 p-3 bg-green-50 border border-green-200 rounded text-green-800 text-sm flex items-center gap-2">
                            <svg class="h-5 w-5 text-green-500" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M9 12l2 2 4-4" />
                            </svg>
                            Your payment has been confirmed. Thank you!
                        </div>
                    @endif
                </div>
            @endif
        </div>
        <div class="space-y-6 px-8 pb-8">
            <div class="bg-gradient-to-r from-pink-50 to-purple-50 p-6 rounded-lg border border-pink-100">
                <h3 class="font-semibold text-lg mb-4 text-gray-800 flex items-center gap-2"><svg
                        class="h-6 w-6 text-pink-500" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M9 12l2 2 4-4" />
                    </svg>What's Next?</h3>
                <div class="space-y-3 text-sm text-gray-700">
                    <div class="flex items-start space-x-3">
                        <div
                            class="w-6 h-6 bg-pink-500 text-white rounded-full flex items-center justify-center text-xs font-bold">
                            1</div>
                        <p>We'll verify your payment within 1-2 hours</p>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div
                            class="w-6 h-6 bg-pink-500 text-white rounded-full flex items-center justify-center text-xs font-bold">
                            2</div>
                        <p>You'll receive confirmation via email and WhatsApp</p>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div
                            class="w-6 h-6 bg-pink-500 text-white rounded-full flex items-center justify-center text-xs font-bold">
                            3</div>
                        <p>Our team will contact you 1 day before your appointment</p>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="/dashboard">
                    <button
                        class="w-full bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-semibold py-3 rounded-lg">View
                        My Bookings</button>
                </a>
                <a href="/booking/create">
                    <button
                        class="w-full border-pink-200 text-pink-600 hover:bg-pink-50 bg-transparent border font-semibold py-3 rounded-lg">Book
                        Another Service</button>
                </a>
            </div>
            <div class="text-center text-sm text-gray-600 space-y-2 bg-gray-50 p-4 rounded-lg">
                <p class="font-medium text-gray-800">Need to make changes?</p>
                <p>📞 Call: +62 21 1234 5678</p>
                <p>💬 WhatsApp: +62 812 3456 7890</p>
                <p>✉️ Email: info@celinebeauty.com</p>
            </div>
        </div>
    </div>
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
</body>

</html>
