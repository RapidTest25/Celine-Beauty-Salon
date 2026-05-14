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
            <h1 class="text-3xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent mb-8">Privacy Policy</h1>
            <p class="text-sm text-gray-500 mb-6">Last updated: {{ date('F d, Y') }}</p>

            <div class="prose prose-pink max-w-none space-y-6 text-gray-700">
                <h2 class="text-xl font-semibold text-gray-800">1. Information We Collect</h2>
                <p>We collect the following types of information when you use our services:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>Personal Information:</strong> Name, email address, phone number, and home address (for home service).</li>
                    <li><strong>Booking Information:</strong> Service preferences, appointment dates, stylist preferences, and booking history.</li>
                    <li><strong>Payment Information:</strong> Payment method and transaction details (processed securely through Midtrans).</li>
                    <li><strong>Usage Data:</strong> Browser type, IP address, and pages visited on our website.</li>
                </ul>

                <h2 class="text-xl font-semibold text-gray-800">2. How We Use Your Information</h2>
                <ul class="list-disc pl-6 space-y-2">
                    <li>To process and manage your bookings and payments.</li>
                    <li>To communicate with you about your appointments and services.</li>
                    <li>To send promotional offers and updates (with your consent).</li>
                    <li>To improve our services and user experience.</li>
                    <li>To comply with legal obligations.</li>
                </ul>

                <h2 class="text-xl font-semibold text-gray-800">3. Data Security</h2>
                <p>We implement appropriate security measures to protect your personal information, including:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Encrypted data transmission (SSL/TLS).</li>
                    <li>Secure payment processing through certified payment gateway (Midtrans).</li>
                    <li>Regular security audits and updates.</li>
                    <li>Access controls to limit data access to authorized personnel only.</li>
                </ul>

                <h2 class="text-xl font-semibold text-gray-800">4. Data Sharing</h2>
                <p>We do not sell your personal information. We may share your data with:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>Payment Processors:</strong> Midtrans for secure payment processing.</li>
                    <li><strong>Service Providers:</strong> Third-party services that help us operate our business.</li>
                    <li><strong>Legal Requirements:</strong> When required by law or to protect our rights.</li>
                </ul>

                <h2 class="text-xl font-semibold text-gray-800">5. Your Rights</h2>
                <p>You have the right to:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Access your personal data stored by us.</li>
                    <li>Request correction of inaccurate data.</li>
                    <li>Request deletion of your account and associated data.</li>
                    <li>Opt out of promotional communications.</li>
                </ul>

                <h2 class="text-xl font-semibold text-gray-800">6. Cookies</h2>
                <p>We use cookies to maintain your session and improve your browsing experience. You can control cookie settings through your browser preferences.</p>

                <h2 class="text-xl font-semibold text-gray-800">7. Data Retention</h2>
                <p>We retain your personal information for as long as your account is active or as needed to provide services. Booking and payment records are retained for a minimum of 5 years for legal and accounting purposes.</p>

                <h2 class="text-xl font-semibold text-gray-800">8. Changes to This Policy</h2>
                <p>We may update this Privacy Policy from time to time. We will notify you of any significant changes via email or through our website.</p>

                <h2 class="text-xl font-semibold text-gray-800">9. Contact Us</h2>
                <p>For any questions or concerns about this Privacy Policy, please contact us at:</p>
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
