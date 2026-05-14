@extends('layouts.admin')
@section('admin_back')
    {{-- tombol back dihilangkan --}}
@endsection
@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">Manage
            Bookings</h1>
        <!-- Hapus tombol Add Booking -->
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($bookings as $booking)
                <div class="rounded-xl border border-pink-100 shadow p-4 bg-white flex flex-col gap-2">
                    <div class="flex justify-between items-center">
                        <div class="font-bold text-pink-600">#{{ $booking->id }} - {{ $booking->service->name ?? '-' }}
                        </div>
                        <span
                            class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold {{ match ($booking->status) {
                                'pending' => 'bg-yellow-100 text-yellow-700',
                                'confirmed' => 'bg-green-100 text-green-700',
                                'completed' => 'bg-purple-100 text-purple-700',
                                'cancelled' => 'bg-red-100 text-red-700',
                                default => 'bg-gray-100 text-gray-500',
                            } }}">{{ ucfirst($booking->status) }}</span>
                    </div>
                    <div class="text-xs text-gray-500 mb-1">User: {{ $booking->user->name ?? '-' }} (ID:
                        {{ $booking->user->id ?? '-' }})</div>
                    <div class="flex flex-wrap gap-2 text-xs">
                        <div><span class="font-semibold">Date:</span> {{ $booking->date }}</div>
                        <div><span class="font-semibold">Time:</span> {{ $booking->time }}</div>
                        <div><span class="font-semibold">Payment:</span> <span
                                class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold {{ match ($booking->payment_status) {
                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                    'paid' => 'bg-green-100 text-green-700',
                                    'failed' => 'bg-red-100 text-red-700',
                                    default => 'bg-gray-100 text-gray-500',
                                } }}">{{ ucfirst($booking->payment_status) }}</span>
                        </div>
                    </div>
                    @if ($booking->payment_proof)
                        <div class="flex items-center gap-2 mt-1">
                            <span class="font-semibold text-xs">Payment Proof:</span>
                            <a href="{{ asset('storage/' . $booking->payment_proof) }}" target="_blank">
                                <img src="{{ asset('storage/' . $booking->payment_proof) }}" alt="Payment Proof"
                                    class="w-10 h-10 object-cover rounded border hover:scale-110 transition-transform duration-200" />
                            </a>
                        </div>
                    @endif
                    <div class="flex flex-wrap gap-2 mt-2">
                        <form method="POST" action="{{ route('admin.bookings.update', $booking->id) }}" class="inline">
                            @csrf
                            @method('PUT')
                            <select name="status" onchange="this.form.submit()"
                                class="rounded-full px-2 py-1 text-xs font-semibold {{ match ($booking->status) {
                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                    'confirmed' => 'bg-green-100 text-green-700',
                                    'completed' => 'bg-purple-100 text-purple-700',
                                    'cancelled' => 'bg-red-100 text-red-700',
                                    default => 'bg-gray-100 text-gray-500',
                                } }}">
                                <option value="pending" @if ($booking->status == 'pending') selected @endif>Pending</option>
                                <option value="confirmed" @if ($booking->status == 'confirmed') selected @endif>Confirmed
                                </option>
                                <option value="completed" @if ($booking->status == 'completed') selected @endif>Completed
                                </option>
                                <option value="cancelled" @if ($booking->status == 'cancelled') selected @endif>Cancelled
                                </option>
                            </select>
                        </form>
                        <form method="POST" action="{{ route('admin.bookings.update', $booking->id) }}" class="inline">
                            @csrf
                            @method('PUT')
                            <select name="payment_status" onchange="this.form.submit()"
                                class="rounded-full px-2 py-1 text-xs font-semibold {{ match ($booking->payment_status) {
                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                    'paid' => 'bg-green-100 text-green-700',
                                    'failed' => 'bg-red-100 text-red-700',
                                    default => 'bg-gray-100 text-gray-500',
                                } }}">
                                <option value="pending" @if ($booking->payment_status == 'pending') selected @endif>Pending</option>
                                <option value="paid" @if ($booking->payment_status == 'paid') selected @endif>Paid</option>
                                <option value="failed" @if ($booking->payment_status == 'failed') selected @endif>Failed</option>
                            </select>
                        </form>
                        @php
                            $waNumber = preg_replace('/[^0-9]/', '', $booking->user->phone ?? '');
                            if (str_starts_with($waNumber, '0')) {
                                $waNumber = '62' . substr($waNumber, 1);
                            }
                            $waMsg = urlencode(
                                "Halo, ini admin Celine Beauty. Kami ingin konfirmasi booking Anda dengan ID #{$booking->id}. Mohon konfirmasi kehadiran Anda. Terima kasih!",
                            );

                            // WhatsApp untuk stylist
                            $stylistWaNumber = '';
                            $stylistWaMsg = '';
                            if ($booking->stylist) {
                                $stylist = \App\Models\Stylist::where('name', $booking->stylist)->first();
                                if ($stylist && $stylist->phone) {
                                    $stylistWaNumber = preg_replace('/[^0-9]/', '', $stylist->phone);
                                    if (str_starts_with($stylistWaNumber, '0')) {
                                        $stylistWaNumber = '62' . substr($stylistWaNumber, 1);
                                    }
                                    $location =
                                        $booking->location === 'home'
                                            ? "di alamat customer: {$booking->home_address}"
                                            : 'di salon';
                                    $stylistWaMsg = urlencode(
                                        "Halo {$booking->stylist}! Ada job baru untuk Anda:\n\n📅 Tanggal: {$booking->date}\n⏰ Jam: {$booking->time}\n💇‍♀️ Service: {$booking->service->name}\n📍 Lokasi: {$location}\n👤 Customer: {$booking->user->name}\n📞 HP Customer: {$booking->user->phone}\n\nBooking ID: #{$booking->id}\nMohon konfirmasi ketersediaan Anda. Terima kasih!",
                                    );
                                }
                            }
                        @endphp
                        @if ($waNumber)
                            <a href="https://wa.me/{{ $waNumber }}?text={{ $waMsg }}" target="_blank"
                                class="inline-flex items-center gap-1 bg-green-100 text-green-700 px-3 py-1 rounded-full font-semibold shadow hover:bg-green-200 transition text-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M16.72 11.06a6 6 0 10-8.48 8.48l.36.36a2 2 0 002.83 0l.36-.36a6 6 0 008.48-8.48z" />
                                </svg>
                                Customer
                            </a>
                        @endif

                        @if ($stylistWaNumber)
                            <a href="https://wa.me/{{ $stylistWaNumber }}?text={{ $stylistWaMsg }}" target="_blank"
                                class="inline-flex items-center gap-1 bg-blue-100 text-blue-700 px-3 py-1 rounded-full font-semibold shadow hover:bg-blue-200 transition text-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                                Stylist
                            </a>
                        @endif

                        <button onclick="showBookingDetail({{ $booking->id }})"
                            class="inline-flex items-center gap-1 bg-gray-100 text-gray-700 px-3 py-1 rounded-full font-semibold shadow hover:bg-gray-200 transition text-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            View
                        </button>
                        <a href="{{ route('admin.bookings.edit', $booking->id) }}"
                            class="flex items-center gap-1 px-3 py-1 bg-purple-100 text-purple-700 rounded-lg shadow hover:bg-purple-200 transition font-semibold text-xs">Edit</a>
                        <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST"
                            class="inline-block delete-booking-form">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                class="flex items-center gap-1 px-3 py-1 bg-red-100 text-red-600 rounded-lg shadow hover:bg-red-200 transition font-semibold text-xs delete-booking-btn">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M6 19a2 2 0 002 2h8a2 2 0 002-2V7H6v12zM19 7V5a2 2 0 00-2-2H7a2 2 0 00-2 2v2m5 4v6m4-6v6" />
                                </svg>
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center text-gray-400 py-8">No bookings found.</div>
            @endforelse
        </div>
    </div>

    <!-- Modal Detail Booking -->
    <div id="bookingDetailModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-900" id="modalTitle">Booking Detail</h3>
                    <button onclick="closeBookingDetail()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                    </button>
                </div>

                <div id="modalContent" class="space-y-4">
                    <!-- Content will be loaded here -->
                </div>

                <div class="flex justify-end mt-6">
                    <button onclick="closeBookingDetail()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const bookings = @json($bookings);

        function showBookingDetail(bookingId) {
            const booking = bookings.find(b => b.id === bookingId);
            if (!booking) return;

            document.getElementById('modalTitle').textContent =
                `Booking #${booking.id} - ${booking.service?.name || 'N/A'}`;

            const modalContent = document.getElementById('modalContent');
            modalContent.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-3">
                    <h4 class="font-semibold text-gray-800 border-b pb-2">Customer Information</h4>
                    <div><strong>Name:</strong> ${booking.user?.name || 'N/A'}</div>
                    <div><strong>Email:</strong> ${booking.user?.email || 'N/A'}</div>
                    <div><strong>Phone:</strong> ${booking.user?.phone || 'N/A'}</div>
                </div>
                
                <div class="space-y-3">
                    <h4 class="font-semibold text-gray-800 border-b pb-2">Service Information</h4>
                    <div><strong>Service:</strong> ${booking.service?.name || 'N/A'}</div>
                    <div><strong>Category:</strong> ${booking.service?.category || 'N/A'}</div>
                    <div><strong>Duration:</strong> ${booking.service?.duration || 'N/A'} minutes</div>
                    <div><strong>Stylist:</strong> ${booking.stylist || 'N/A'}</div>
                </div>
                
                <div class="space-y-3">
                    <h4 class="font-semibold text-gray-800 border-b pb-2">Booking Details</h4>
                    <div><strong>Date:</strong> ${booking.date}</div>
                    <div><strong>Time:</strong> ${booking.time}</div>
                    <div><strong>Location:</strong> ${booking.location === 'home' ? 'Home Service' : 'At Salon'}</div>
                    ${booking.location === 'home' && booking.home_address ? `<div><strong>Address:</strong> ${booking.home_address}</div>` : ''}
                    ${booking.notes ? `<div><strong>Notes:</strong> ${booking.notes}</div>` : ''}
                </div>
                
                <div class="space-y-3">
                    <h4 class="font-semibold text-gray-800 border-b pb-2">Payment & Status</h4>
                    <div><strong>Status:</strong> <span class="px-2 py-1 rounded-full text-xs font-semibold ${getStatusClass(booking.status)}">${booking.status?.charAt(0).toUpperCase() + booking.status?.slice(1)}</span></div>
                    <div><strong>Payment Status:</strong> <span class="px-2 py-1 rounded-full text-xs font-semibold ${getPaymentStatusClass(booking.payment_status)}">${booking.payment_status?.charAt(0).toUpperCase() + booking.payment_status?.slice(1)}</span></div>
                    <div><strong>Payment Method:</strong> ${booking.payment_method || 'N/A'}</div>
                    ${booking.original_price ? `<div><strong>Original Price:</strong> Rp ${Number(booking.original_price).toLocaleString('id-ID')}</div>` : ''}
                    ${booking.voucher_code ? `<div><strong>Voucher:</strong> ${booking.voucher_code} (-Rp ${Number(booking.voucher_discount || 0).toLocaleString('id-ID')})</div>` : ''}
                    <div><strong>Final Price:</strong> Rp ${Number(booking.final_price || booking.service?.price || 0).toLocaleString('id-ID')}</div>
                    ${booking.payment_proof ? `
                                <div>
                                    <strong>Payment Proof:</strong><br>
                                    <img src="/storage/${booking.payment_proof}" alt="Payment Proof" class="mt-2 max-w-xs rounded border shadow">
                                </div>
                            ` : ''}
                </div>
            </div>
            
            <div class="mt-6 pt-4 border-t">
                <div class="flex flex-wrap gap-2">
                    ${booking.user?.phone ? `
                                <a href="https://wa.me/${formatPhoneNumber(booking.user.phone)}?text=${encodeURIComponent('Halo, ini admin Celine Beauty. Kami ingin konfirmasi booking Anda dengan ID #' + booking.id + '. Mohon konfirmasi kehadiran Anda. Terima kasih!')}" target="_blank" class="inline-flex items-center gap-1 bg-green-100 text-green-700 px-3 py-1 rounded-full font-semibold shadow hover:bg-green-200 transition text-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M16.72 11.06a6 6 0 10-8.48 8.48l.36.36a2 2 0 002.83 0l.36-.36a6 6 0 008.48-8.48z" />
                                    </svg>
                                    WhatsApp Customer
                                </a>
                            ` : ''}
                    
                    <a href="/admin/bookings/${booking.id}/edit" class="inline-flex items-center gap-1 bg-purple-100 text-purple-700 px-3 py-1 rounded-full font-semibold shadow hover:bg-purple-200 transition text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit Booking
                    </a>
                </div>
            </div>
        `;

            document.getElementById('bookingDetailModal').classList.remove('hidden');
        }

        function closeBookingDetail() {
            document.getElementById('bookingDetailModal').classList.add('hidden');
        }

        function formatPhoneNumber(phone) {
            let waNumber = phone.replace(/[^0-9]/g, '');
            if (waNumber.startsWith('0')) {
                waNumber = '62' + waNumber.substring(1);
            }
            return waNumber;
        }

        function getStatusClass(status) {
            switch (status) {
                case 'pending':
                    return 'bg-yellow-100 text-yellow-700';
                case 'confirmed':
                    return 'bg-green-100 text-green-700';
                case 'completed':
                    return 'bg-purple-100 text-purple-700';
                case 'cancelled':
                    return 'bg-red-100 text-red-700';
                default:
                    return 'bg-gray-100 text-gray-500';
            }
        }

        function getPaymentStatusClass(status) {
            switch (status) {
                case 'pending':
                    return 'bg-yellow-100 text-yellow-700';
                case 'paid':
                    return 'bg-green-100 text-green-700';
                case 'failed':
                    return 'bg-red-100 text-red-700';
                default:
                    return 'bg-gray-100 text-gray-500';
            }
        }

        // Close modal when clicking outside
        document.getElementById('bookingDetailModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeBookingDetail();
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.delete-booking-btn').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const form = this.closest('form');
                    Swal.fire({
                        title: 'Delete Booking?',
                        text: 'This action cannot be undone!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '{{ session('
                                        success ') }}',
                timer: 2000,
                showConfirmButton: false
            });
        </script>
    @endif
    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                html: '{!! implode(' < br > ', $errors->all()) !!}',
            });
        </script>
    @endif
@endsection
