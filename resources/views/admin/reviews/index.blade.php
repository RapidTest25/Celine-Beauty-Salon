@extends('layouts.admin')

@section('content')
<div x-data="reviewModal()" x-init="window.reviewModalRef = $data">
    <div class="mb-6 flex justify-between items-center">
        <h1 class="text-2xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">Manage Reviews</h1>
        <button @click="showAdd = true" class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-4 py-2 rounded-lg font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition">+ Add Review</button>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($reviews as $review)
            <div class="rounded-xl border border-pink-100 shadow p-4 bg-white flex flex-col gap-2">
                <div class="flex justify-between items-center">
                    <div class="font-bold text-pink-600">{{ $review->user->name ?? '-' }} <span class="text-xs text-gray-400">(ID: {{ $review->user_id }})</span></div>
                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold @if($review->status=='pending') bg-yellow-100 text-yellow-700 @elseif($review->status=='approved') bg-green-100 text-green-700 @elseif($review->status=='rejected') bg-red-100 text-red-700 @else bg-gray-100 text-gray-500 @endif">{{ ucfirst($review->status) }}</span>
                </div>
                <div class="text-xs text-gray-500 mb-1">@if($review->booking_id)<span class="inline-block bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-xs font-semibold">#{{ $review->booking_id }}</span>@else-@endif</div>
                <div class="flex items-center gap-2 text-xs">
                    <span class="inline-flex items-center gap-1 bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full text-xs font-semibold">
                        @for($i=0;$i<$review->rating;$i++)<svg class="w-3 h-3 inline" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.175c.969 0 1.371 1.24.588 1.81l-3.38 2.455a1 1 0 00-.364 1.118l1.287 3.967c.3.921-.755 1.688-1.54 1.118l-3.38-2.455a1 1 0 00-1.175 0l-3.38 2.455c-.784.57-1.838-.197-1.54-1.118l1.287-3.967a1 1 0 00-.364-1.118L2.049 9.394c-.783-.57-.38-1.81.588-1.81h4.175a1 1 0 00.95-.69l1.286-3.967z" />
                            </svg>@endfor
                            {{ $review->rating }}/5
                    </span>
                </div>
                <div class="text-xs text-gray-500 mb-1" title="{{ $review->comment }}">{{ \Illuminate\Support\Str::limit($review->comment, 30) }}</div>
                <div class="flex flex-wrap gap-2 mt-2">
                    <button @click="openEdit({ id: {{ $review->id }}, user_id: {{ $review->user_id }}, booking_id: {{ $review->booking_id ?? 'null' }}, rating: {{ $review->rating }}, comment: `{{ addslashes($review->comment) }}`, status: '{{ $review->status }}' })" class="inline-flex items-center gap-1 bg-gradient-to-r from-pink-500 to-purple-500 text-white px-4 py-1 rounded-full font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition text-xs"><svg class='w-4 h-4' fill='none' stroke='currentColor' stroke-width='2' viewBox='0 0 24 24'>
                            <path d='M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 112.828 2.828L11.828 15.828a2 2 0 01-2.828 0L9 13zm-6 6h6v-2a2 2 0 012-2h2a2 2 0 012 2v2h6' />
                        </svg>Edit</button>
                    <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1 bg-red-100 text-red-600 px-4 py-1 rounded-full font-semibold shadow hover:bg-red-200 transition text-xs"><svg class='w-4 h-4' fill='none' stroke='currentColor' stroke-width='2' viewBox='0 0 24 24'>
                                <path d='M6 19a2 2 0 002 2h8a2 2 0 002-2V7H6v12zM19 7V5a2 2 0 00-2-2H7a2 2 0 00-2 2v2m5 4v6m4-6v6' />
                            </svg>Delete</button>
                    </form>
                </div>
            </div>
            @empty
            <div class="text-center text-gray-400 py-8">No reviews found.</div>
            @endforelse
        </div>
    </div>
    <!-- Add Review Modal -->
    <div x-show="showAdd" class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-40" style="display: none;">
        <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-md relative">
            <button @click="showAdd = false" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600">&times;</button>
            <h2 class="text-xl font-bold mb-4">Add Review</h2>
            <form action="{{ url('/admin/reviews') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block font-semibold mb-1">User</label>
                    <select name="user_id" class="w-full border rounded px-3 py-2" required>
                        <option value="">Select user</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Booking (optional)</label>
                    <select name="booking_id" class="w-full border rounded px-3 py-2">
                        <option value="">-</option>
                        @foreach($bookings as $booking)
                        <option value="{{ $booking->id }}">#{{ $booking->id }} - {{ $booking->date }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Rating</label>
                    <input type="number" name="rating" min="1" max="5" class="w-full border rounded px-3 py-2" value="5" required>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Comment</label>
                    <textarea name="comment" class="w-full border rounded px-3 py-2" required></textarea>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Status</label>
                    <select name="status" class="w-full border rounded px-3 py-2" required>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                <div class="flex gap-2 mt-4">
                    <button type="submit" class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-6 py-2 rounded-lg font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition">Save</button>
                    <button type="button" @click="showAdd = false" class="px-6 py-2 rounded-lg border font-semibold text-pink-500 bg-white shadow">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Edit Review Modal -->
    <div x-show="showEdit" class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-40" style="display: none;">
        <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-md relative">
            <button @click="showEdit = false" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600">&times;</button>
            <h2 class="text-xl font-bold mb-4">Edit Review</h2>
            <form id="editReviewForm" action="" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-semibold mb-1">User</label>
                    <select name="user_id" x-model="editReview.user_id" class="w-full border rounded px-3 py-2" required>
                        <option value="">Select user</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Booking (optional)</label>
                    <select name="booking_id" x-model="editReview.booking_id" class="w-full border rounded px-3 py-2">
                        <option value="">-</option>
                        @foreach($bookings as $booking)
                        <option value="{{ $booking->id }}">#{{ $booking->id }} - {{ $booking->date }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Rating</label>
                    <input type="number" name="rating" min="1" max="5" x-model="editReview.rating" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Comment</label>
                    <textarea name="comment" x-model="editReview.comment" class="w-full border rounded px-3 py-2" required></textarea>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Status</label>
                    <select name="status" x-model="editReview.status" class="w-full border rounded px-3 py-2" required>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                <div class="flex gap-2 mt-4">
                    <button type="submit" class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-6 py-2 rounded-lg font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition">Update</button>
                    <button type="button" @click="showEdit = false" class="px-6 py-2 rounded-lg border font-semibold text-pink-500 bg-white shadow">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Alpine.js for modal -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('reviewModal', () => ({
            showAdd: false,
            showEdit: false,
            editReview: {},
            openEdit(review) {
                this.editReview = {
                    ...review
                };
                this.showEdit = true;
                setTimeout(() => {
                    document.getElementById('editReviewForm').action = '/admin/reviews/' + review.id;
                }, 10);
            }
        }));
    });
    // Tutup modal dan reload setelah submit sukses
    document.addEventListener('DOMContentLoaded', function() {
        const addForm = document.querySelector('form[action="{{ url(' / admin / reviews ') }}"]');
        if (addForm) {
            addForm.addEventListener('submit', function() {
                setTimeout(() => {
                    window.location.reload();
                }, 500);
            });
        }
        const editForm = document.getElementById('editReviewForm');
        if (editForm) {
            editForm.addEventListener('submit', function() {
                setTimeout(() => {
                    window.location.reload();
                }, 500);
            });
        }
    });
</script>
@if(session('success'))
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
@if($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        html: `{!! implode('<br>', $errors->all()) !!}`,
    });
</script>
@endif
</script>
@endsection