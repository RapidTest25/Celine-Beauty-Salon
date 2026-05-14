@extends('layouts.app')
@section('content')
<!-- Header matching landing page -->
<header class="bg-white/95 backdrop-blur-sm shadow-sm border-b sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-auto md:h-16 py-2 md:py-0">
            <div class="flex items-center space-x-3 flex-shrink-0">
                <img src="{{ asset('assets/images/logo-celine.png') }}" alt="Celine Beauty Logo"
                    class="h-10 w-auto rounded-lg shadow-sm">
                <div>
                    <h1 class="text-lg md:text-2xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent whitespace-nowrap">
                        Celine Beauty</h1>
                    <p class="text-xs text-gray-500 whitespace-nowrap">Professional Beauty Services</p>
                </div>
            </div>
            <nav class="hidden md:flex space-x-8">
                <a href="/#services" class="text-gray-700 hover:text-pink-500 transition-colors">Services</a>
                <a href="/#gallery" class="text-gray-700 hover:text-pink-500 transition-colors">Gallery</a>
                <a href="/#about" class="text-gray-700 hover:text-pink-500 transition-colors">About</a>
                <a href="/#contact" class="text-gray-700 hover:text-pink-500 transition-colors">Contact</a>
            </nav>
            <div class="flex space-x-2">
                @auth
                    <a href="/dashboard" class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-3 py-2 rounded-lg font-semibold text-sm md:text-base">Dashboard</a>
                @else
                    <a href="/login" class="border-pink-200 text-pink-600 hover:bg-pink-50 bg-transparent border px-3 py-2 rounded-lg font-semibold text-sm md:text-base">Login</a>
                    <a href="/register" class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-3 py-2 rounded-lg font-semibold text-sm md:text-base">Register</a>
                @endauth
            </div>
        </div>
    </div>
</header>

<div class="min-h-screen bg-gradient-to-br from-rose-50 via-pink-50 to-purple-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-xl p-8 md:p-12">
            <h1 class="text-3xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent mb-8">Terms of Service</h1>
            <p class="text-sm text-gray-500 mb-6">Last updated: {{ date('F d, Y') }}</p>

            <div class="prose prose-pink max-w-none space-y-6 text-gray-700">
                <h2 class="text-xl font-semibold text-gray-800">1. Acceptance of Terms</h2>
                <p>By accessing and using the Celine Beauty Salon website and services, you agree to be bound by these Terms of Service. If you do not agree with any part of these terms, please do not use our services.</p>

                <h2 class="text-xl font-semibold text-gray-800">2. Services</h2>
                <p>Celine Beauty Salon provides beauty services including but not limited to eyelash extensions, eyebrow embroidery, nail art, and other beauty treatments. Services are available both at our salon location and as home service (where applicable).</p>

                <h2 class="text-xl font-semibold text-gray-800">3. Booking & Appointments</h2>
                <ul class="list-disc pl-6 space-y-2">
                    <li>All bookings must be made through our website or authorized channels.</li>
                    <li>A booking is confirmed only after successful payment.</li>
                    <li>Cancellations must be made at least 24 hours before the scheduled appointment.</li>
                    <li>Late cancellations or no-shows may result in a cancellation fee.</li>
                </ul>

                <h2 class="text-xl font-semibold text-gray-800">4. Payment</h2>
                <ul class="list-disc pl-6 space-y-2">
                    <li>All prices are listed in Indonesian Rupiah (IDR).</li>
                    <li>Payment must be completed at the time of booking.</li>
                    <li>We accept payments through our integrated payment gateway (Midtrans).</li>
                    <li>Refunds are processed within 7-14 business days for eligible cancellations.</li>
                </ul>

                <h2 class="text-xl font-semibold text-gray-800">5. User Accounts</h2>
                <ul class="list-disc pl-6 space-y-2">
                    <li>You are responsible for maintaining the confidentiality of your account credentials.</li>
                    <li>You must provide accurate and complete information when creating an account.</li>
                    <li>You are responsible for all activities that occur under your account.</li>
                </ul>

                <h2 class="text-xl font-semibold text-gray-800">6. Vouchers & Promotions</h2>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Vouchers are subject to terms and conditions specified at the time of issuance.</li>
                    <li>Vouchers cannot be exchanged for cash.</li>
                    <li>Celine Beauty Salon reserves the right to modify or cancel promotions at any time.</li>
                </ul>

                <h2 class="text-xl font-semibold text-gray-800">7. Limitation of Liability</h2>
                <p>Celine Beauty Salon shall not be liable for any indirect, incidental, or consequential damages arising from the use of our services. Our total liability shall not exceed the amount paid for the specific service in question.</p>

                <h2 class="text-xl font-semibold text-gray-800">8. Changes to Terms</h2>
                <p>We reserve the right to modify these terms at any time. Changes will be effective immediately upon posting on our website. Continued use of our services constitutes acceptance of the modified terms.</p>

                <h2 class="text-xl font-semibold text-gray-800">9. Contact</h2>
                <p>If you have any questions about these Terms of Service, please contact us at:</p>
                <ul class="list-disc pl-6">
                    <li>Email: info@celinebeauty.com</li>
                    <li>WhatsApp: +62 896 6285 670</li>
                </ul>
            </div>

            <div class="mt-8 pt-6 border-t">
                <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 text-pink-600 hover:text-pink-700 font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg>
                    Back
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
