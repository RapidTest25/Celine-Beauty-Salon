@extends('layouts.admin')

@section('content')
    <div x-data="adminDashboard()" x-init="init()">
        <!-- Mobile-responsive header -->
        <div class="mb-4 sm:mb-6">
            <h1
                class="text-xl sm:text-2xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                Dashboard Overview
            </h1>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6">
            <!-- Performance Metrics - Mobile Responsive Grid -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-6 mb-6 sm:mb-8">
                <!-- Total Bookings -->
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-3 sm:p-4 md:p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div class="min-w-0 flex-1">
                            <p class="text-blue-100 text-xs sm:text-sm truncate">Total Bookings</p>
                            <p class="text-lg sm:text-xl md:text-2xl font-bold">{{ $totalBookings ?? 0 }}</p>
                        </div>
                        <div class="bg-blue-400 bg-opacity-30 rounded-full p-2 sm:p-3 ml-2">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Total Revenue -->
                <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-3 sm:p-4 md:p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div class="min-w-0 flex-1">
                            <p class="text-green-100 text-xs sm:text-sm truncate">Total Revenue</p>
                            <p class="text-lg sm:text-xl md:text-2xl font-bold">
                                @php $rev = isset($revenue) ? $revenue : 0; @endphp
                                @if ($rev >= 1000000)
                                    Rp {{ number_format($rev / 1000000, 1) }}M
                                @elseif($rev >= 1000)
                                    Rp {{ number_format($rev / 1000) }}K
                                @elseif($rev > 0)
                                    Rp {{ number_format($rev) }}
                                @else
                                    Rp 0
                                @endif
                            </p>
                        </div>
                        <div class="bg-green-400 bg-opacity-30 rounded-full p-2 sm:p-3 ml-2">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Today's Bookings -->
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg p-3 sm:p-4 md:p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div class="min-w-0 flex-1">
                            <p class="text-purple-100 text-xs sm:text-sm truncate">Today's Bookings</p>
                            <p class="text-lg sm:text-xl md:text-2xl font-bold">{{ $todayBookings ?? 0 }}</p>
                        </div>
                        <div class="bg-purple-400 bg-opacity-30 rounded-full p-2 sm:p-3 ml-2">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Pending Payment -->
                <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg p-3 sm:p-4 md:p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div class="min-w-0 flex-1">
                            <p class="text-orange-100 text-xs sm:text-sm truncate">Pending Payment</p>
                            <p class="text-lg sm:text-xl md:text-2xl font-bold">
                                {{ isset($pendingPayments) ? $pendingPayments->count() : 0 }}</p>
                        </div>
                        <div class="bg-orange-400 bg-opacity-30 rounded-full p-2 sm:p-3 ml-2">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section - Mobile Responsive -->
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-4 sm:gap-6 md:gap-8 mb-6 sm:mb-8">
                <!-- Booking Trends Chart -->
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg p-4 sm:p-6">
                    <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-3 sm:mb-4">Booking Trends</h3>
                    <div class="h-48 sm:h-56 md:h-64">
                        <canvas id="bookingChart"></canvas>
                    </div>
                </div>

                <!-- Pending Payment Validations -->
                <div class="bg-gradient-to-br from-yellow-50 to-orange-50 rounded-lg p-4 sm:p-6">
                    <div class="flex items-center justify-between mb-3 sm:mb-4">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-900">Pending Payment Validations</h3>
                        <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2 py-1 rounded-full">
                            {{ isset($pendingPayments) ? $pendingPayments->count() : 0 }} pending
                        </span>
                    </div>

                    <div class="space-y-3 max-h-72 overflow-y-auto">
                        @if (isset($pendingPayments) && $pendingPayments->count() > 0)
                            @foreach ($pendingPayments as $payment)
                                <div class="bg-white rounded-lg p-4 border border-yellow-200 shadow-sm">
                                    <div
                                        class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-3 sm:space-y-0">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-3 mb-2">
                                                <div
                                                    class="w-8 h-8 bg-gradient-to-r from-yellow-400 to-orange-400 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                                    {{ strtoupper(substr($payment->user->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <p class="font-medium text-gray-900 text-sm">{{ $payment->user->name }}
                                                    </p>
                                                    <p class="text-xs text-gray-600">{{ $payment->service->name }}</p>
                                                </div>
                                            </div>
                                            <div class="text-xs text-gray-600 space-y-1">
                                                <p><span class="font-medium">Date:</span> {{ $payment->date }} at
                                                    {{ $payment->time }}</p>
                                                <p><span class="font-medium">Amount:</span> Rp
                                                    {{ number_format($payment->final_price) }}</p>
                                                @if ($payment->payment_proof)
                                                    <p class="text-xs text-blue-600 font-medium flex items-center">
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13">
                                                            </path>
                                                        </svg>
                                                        Payment proof available
                                                    </p>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-2">
                                            @if ($payment->payment_proof)
                                                <button
                                                    onclick="viewPaymentProof('{{ asset('storage/' . $payment->payment_proof) }}', {{ $payment->id }})"
                                                    class="px-3 py-1.5 bg-blue-100 text-blue-700 text-xs font-medium rounded-lg hover:bg-blue-200 transition-colors">
                                                    View Proof
                                                </button>
                                            @endif
                                            <button onclick="validatePayment({{ $payment->id }}, 'approve')"
                                                class="px-3 py-1.5 bg-green-100 text-green-700 text-xs font-medium rounded-lg hover:bg-green-200 transition-colors">
                                                Approve
                                            </button>
                                            <button onclick="validatePayment({{ $payment->id }}, 'reject')"
                                                class="px-3 py-1.5 bg-red-100 text-red-700 text-xs font-medium rounded-lg hover:bg-red-200 transition-colors">
                                                Reject
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-8">
                                <div
                                    class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                                        </path>
                                    </svg>
                                </div>
                                <p class="text-gray-500 text-sm">No pending payments to validate</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Recent Activities - Mobile Responsive -->
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-4 sm:gap-6 md:gap-8 mb-6 sm:mb-8">
                <!-- Recent Bookings -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg p-4 sm:p-6">
                    <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-3 sm:mb-4">Recent Bookings</h3>
                    <div class="space-y-2 sm:space-y-3">
                        @if (isset($newBookings) && $newBookings->count() > 0)
                            @foreach ($newBookings->take(5) as $booking)
                                <div
                                    class="flex flex-col sm:flex-row sm:items-center sm:justify-between p-3 bg-white rounded-lg shadow-sm space-y-2 sm:space-y-0">
                                    <div class="flex items-center space-x-3">
                                        <div
                                            class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                            {{ strtoupper(substr($booking->user->name, 0, 1)) }}
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="font-medium text-gray-900 text-sm sm:text-base truncate">
                                                {{ $booking->user->name }}</p>
                                            <p class="text-xs sm:text-sm text-gray-600 truncate">
                                                {{ $booking->service->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $booking->date }} at
                                                {{ $booking->time }}</p>
                                        </div>
                                    </div>
                                    <div class="flex justify-between sm:text-right sm:block">
                                        <div class="flex flex-col sm:flex-row gap-1 sm:gap-2 items-start sm:items-center">
                                            @if ($booking->status == 'confirmed')
                                                <span class="inline-block px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Confirmed</span>
                                            @elseif($booking->status == 'pending')
                                                <span class="inline-block px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                            @else
                                                <span class="inline-block px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">{{ ucfirst($booking->status) }}</span>
                                            @endif
                                            @if ($booking->payment_status == 'paid')
                                                <span class="inline-block px-2 py-1 text-xs rounded-full bg-green-50 text-green-700 border border-green-200">Paid</span>
                                            @elseif($booking->payment_status == 'pending')
                                                <span class="inline-block px-2 py-1 text-xs rounded-full bg-yellow-50 text-yellow-700 border border-yellow-200">Pending</span>
                                            @else
                                                <span class="inline-block px-2 py-1 text-xs rounded-full bg-red-50 text-red-700 border border-red-200">{{ ucfirst($booking->payment_status) }}</span>
                                            @endif
                                        </div>
                                        <p class="text-sm font-semibold text-gray-900 sm:mt-1">Rp
                                            {{ number_format($booking->final_price) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center text-gray-500 py-6 sm:py-8">
                                <svg class="w-8 h-8 sm:w-12 sm:h-12 mx-auto mb-3 sm:mb-4 text-gray-300" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="text-sm sm:text-base">No recent bookings</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-gradient-to-br from-pink-50 to-purple-50 rounded-lg p-4 sm:p-6">
                    <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-3 sm:mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-2 gap-3 sm:gap-4">
                        <a href="{{ route('admin.booking-times.index') }}"
                            class="group bg-white rounded-lg p-3 sm:p-4 shadow-sm hover:shadow-md transition-shadow text-center">
                            <div
                                class="w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg mx-auto mb-2 sm:mb-3 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6 text-white" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <p class="font-medium text-gray-900 text-xs sm:text-sm">Booking Times</p>
                            <p class="text-xs text-gray-600 hidden sm:block">Manage available times</p>
                        </a>

                        <a href="{{ route('admin.gallery-management.index') }}"
                            class="group bg-white rounded-lg p-3 sm:p-4 shadow-sm hover:shadow-md transition-shadow text-center">
                            <div
                                class="w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-lg mx-auto mb-2 sm:mb-3 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6 text-white" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <p class="font-medium text-gray-900 text-xs sm:text-sm">Gallery Management</p>
                            <p class="text-xs text-gray-600 hidden sm:block">Manage gallery photos</p>
                        </a>

                        <a href="{{ route('admin.users.index') }}"
                            class="group bg-white rounded-lg p-3 sm:p-4 shadow-sm hover:shadow-md transition-shadow text-center">
                            <div
                                class="w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg mx-auto mb-2 sm:mb-3 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6 text-white" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <p class="font-medium text-gray-900 text-xs sm:text-sm">Manage Users</p>
                            <p class="text-xs text-gray-600 hidden sm:block">View user accounts</p>
                        </a>

                        <a href="{{ route('admin.reviews.index') }}"
                            class="group bg-white rounded-lg p-3 sm:p-4 shadow-sm hover:shadow-md transition-shadow text-center">
                            <div
                                class="w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12 bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg mx-auto mb-2 sm:mb-3 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6 text-white" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                </svg>
                            </div>
                            <p class="font-medium text-gray-900 text-xs sm:text-sm">Manage Reviews</p>
                            <p class="text-xs text-gray-600 hidden sm:block">View customer reviews</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Proof Modal -->
        <div x-show="showPaymentModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform scale-90"
            x-transition:enter-end="opacity-100 transform scale-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 transform scale-100"
            x-transition:leave-end="opacity-0 transform scale-90"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-75"
            @click.self="closePaymentModal()">
            <div class="relative max-w-4xl max-h-[90vh] bg-white rounded-lg shadow-xl overflow-hidden">
                <!-- Modal Header -->
                <div class="flex items-center justify-between p-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-900">Payment Proof</h3>
                    <button @click="closePaymentModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Modal Content -->
                <div class="p-4">
                    <div class="text-center">
                        <img :src="currentPaymentImage" alt="Payment Proof"
                            class="max-w-full max-h-[70vh] mx-auto rounded-lg shadow-md"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <div style="display:none;" class="bg-gray-100 rounded-lg p-8 text-center">
                            <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="text-gray-500">Image not available</p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-center gap-4 mt-6" x-show="currentBookingId">
                        <button onclick="validatePayment(this.closest('[x-data]').__x.$data.currentBookingId, 'approve')"
                            class="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                            ✓ Approve Payment
                        </button>
                        <button onclick="validatePayment(this.closest('[x-data]').__x.$data.currentBookingId, 'reject')"
                            class="px-6 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors">
                            ✗ Reject Payment
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Global functions for payment validation
        window.validatePayment = function(bookingId, action) {
            if (!window.Swal) {
                console.error('SweetAlert2 not loaded');
                return;
            }

            Swal.fire({
                title: action === 'approve' ? 'Approve Payment?' : 'Reject Payment?',
                text: action === 'approve' ?
                    'This will confirm the booking and mark payment as paid.' :
                    'This will cancel the booking and mark payment as failed.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: action === 'approve' ? '#10b981' : '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: action === 'approve' ? 'Yes, Approve!' : 'Yes, Reject!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Processing...',
                        text: 'Please wait while we process the payment validation.',
                        icon: 'info',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        willOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    fetch(`/admin/validate-payment/${bookingId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    .getAttribute('content')
                            },
                            body: JSON.stringify({
                                action
                            })
                        })
                        .then(response => response.json())
                        .then(responseData => {
                            if (responseData.success) {
                                // Show success message
                                Swal.fire({
                                    title: 'Success!',
                                    text: responseData.message,
                                    icon: 'success',
                                    confirmButtonColor: '#10b981'
                                }).then(() => {
                                    // Reload page to refresh data
                                    location.reload();
                                });
                            } else {
                                throw new Error(responseData.message || 'Unknown error occurred');
                            }
                        })
                        .catch(error => {
                            console.error('Payment validation error:', error);
                            Swal.fire({
                                title: 'Error!',
                                text: 'Error processing payment validation: ' + error.message,
                                icon: 'error',
                                confirmButtonColor: '#ef4444'
                            });
                        });
                }
            });
        };

        // Global function for viewing payment proof
        window.viewPaymentProof = function(imageUrl, bookingId) {
            if (!window.Swal) {
                console.error('SweetAlert2 not loaded');
                return;
            }

            Swal.fire({
                title: 'Payment Proof',
                html: `
            <div class="text-center">
                <img src="${imageUrl}" 
                     alt="Payment Proof" 
                     class="max-w-full h-auto rounded-lg shadow-lg mx-auto"
                     style="max-height: 400px;"
                     onerror="console.error('Image failed to load:', this.src); this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgdmlld0JveD0iMCAwIDMwMCAyMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHJlY3Qgd2lkdGg9IjMwMCIgaGVpZ2h0PSIyMDAiIGZpbGw9IiNGNUY1RjUiLz48dGV4dCB4PSIxNTAiIHk9IjEwMCIgZm9udC1mYW1pbHk9IkFyaWFsLCBzYW5zLXNlcmlmIiBmb250LXNpemU9IjE0IiBmaWxsPSIjOTk5OTk5IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5JbWFnZSBOb3QgRm91bmQ8L3RleHQ+PC9zdmc+';"
                     />
                <div class="mt-4 flex justify-center gap-3">
                    <button onclick="validatePayment(${bookingId}, 'approve')" 
                            class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                        ✓ Approve
                    </button>
                    <button onclick="validatePayment(${bookingId}, 'reject')" 
                            class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                        ✗ Reject
                    </button>
                </div>
            </div>
        `,
                width: 600,
                showConfirmButton: false,
                showCancelButton: true,
                cancelButtonText: 'Close',
                cancelButtonColor: '#6b7280'
            });
        };

        function adminDashboard() {
            return {
                showPaymentModal: false,
                currentPaymentImage: '',
                currentBookingId: null,

                init() {
                    this.initCharts();
                },

                viewPaymentProof(imageUrl, bookingId) {
                    this.currentPaymentImage = imageUrl;
                    this.currentBookingId = bookingId;
                    this.showPaymentModal = true;
                },

                closePaymentModal() {
                    this.showPaymentModal = false;
                    this.currentPaymentImage = '';
                    this.currentBookingId = null;
                },


                initCharts() {
                    // Wait for DOM to be ready
                    setTimeout(() => {
                        const bookingCtx = document.getElementById('bookingChart');

                        if (bookingCtx) {
                            // Get actual data from backend
                            const trendsData = @json($bookingTrends ?? []);
                            const labels = trendsData.map(item => item.day || 'N/A');
                            const bookingsData = trendsData.map(item => item.bookings || 0);

                            new Chart(bookingCtx, {
                                type: 'line',
                                data: {
                                    labels: labels.length > 0 ? labels : ['Mon', 'Tue', 'Wed', 'Thu', 'Fri',
                                        'Sat', 'Sun'
                                    ],
                                    datasets: [{
                                        label: 'Bookings',
                                        data: bookingsData.length > 0 ? bookingsData : [2, 5, 3, 8,
                                            4, 6, 7
                                        ],
                                        borderColor: 'rgb(59, 130, 246)',
                                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                        tension: 0.4
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    plugins: {
                                        legend: {
                                            display: false
                                        }
                                    },
                                    scales: {
                                        y: {
                                            beginAtZero: true
                                        }
                                    }
                                }
                            });
                        } else {
                            console.error('Booking chart element not found');
                        }
                    }, 100);
                }
            }
        }

        // DOM Ready initialization
        document.addEventListener('DOMContentLoaded', function() {
            // Dashboard is ready
        });
    </script>
@endsection

@section('scripts')
    <!-- Load libraries with proper error handling -->
    <script>
        // Library loading with fallbacks
        function loadScript(src, callback) {
            const script = document.createElement('script');
            script.src = src;
            script.onload = callback;
            script.onerror = function() {
                console.error('Failed to load script:', src);
                if (callback) callback();
            };
            document.head.appendChild(script);
        }

        // Load Chart.js
        loadScript('https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js', function() {
            // Load SweetAlert2
            loadScript('https://cdn.jsdelivr.net/npm/sweetalert2@11.10.5/dist/sweetalert2.all.min.js', function() {
                // Load Alpine.js last
                loadScript('https://unpkg.com/alpinejs@3.13.5/dist/cdn.min.js', function() {
                    // Initialize dashboard after all libraries loaded
                    setTimeout(initializeDashboard, 100);
                });
            });
        });

        // Dashboard initialization
        function initializeDashboard() {
            // Dashboard initialized with all libraries
        }
    </script>
@endsection
