@extends('layouts.admin')
@section('admin_back')
<a href="{{ route('admin.bookings.index') }}" class="border border-gray-300 rounded-lg px-5 py-2 flex items-center gap-2 text-gray-700 hover:bg-gray-100">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path d="M15 19l-7-7 7-7" />
    </svg>
    Back to Bookings
</a>
@endsection
@section('content')
<div class="max-w-xl mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6 bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">Edit Booking</h1>
    <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST" class="bg-white rounded-xl shadow p-6 space-y-6">
        @csrf
        @method('PUT')
        <div class="space-y-2">
            <label class="block font-semibold mb-1">Service</label>
            <select name="service_id" class="w-full border rounded px-3 py-2" required>
                @foreach($services as $service)
                <option value="{{ $service->id }}" @if($booking->service_id == $service->id) selected @endif>{{ $service->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="space-y-2">
            <label class="block font-semibold mb-1">Stylist</label>
            <input type="text" name="stylist" class="w-full border rounded px-3 py-2" value="{{ old('stylist', $booking->stylist) }}" required>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div class="space-y-2">
                <label class="block font-semibold mb-1">Location</label>
                <select name="location" class="w-full border rounded px-3 py-2" required>
                    <option value="salon" @if($booking->location=='salon') selected @endif>Salon</option>
                    <option value="home" @if($booking->location=='home') selected @endif>Home</option>
                </select>
            </div>
            <div class="space-y-2">
                <label class="block font-semibold mb-1">Date</label>
                <input type="date" name="date" class="w-full border rounded px-3 py-2" value="{{ old('date', $booking->date) }}" required>
            </div>
            <div class="space-y-2">
                <label class="block font-semibold mb-1">Time</label>
                <input type="time" name="time" class="w-full border rounded px-3 py-2" value="{{ old('time', $booking->time) }}" required>
            </div>
        </div>
        <div class="space-y-2">
            <label class="block font-semibold mb-1">Notes</label>
            <textarea name="notes" class="w-full border rounded px-3 py-2" rows="2">{{ old('notes', $booking->notes) }}</textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div class="space-y-2">
                <label class="block font-semibold mb-1">Status</label>
                <select name="status" class="w-full border rounded px-3 py-2" required>
                    <option value="pending" @if($booking->status=='pending') selected @endif>Pending</option>
                    <option value="confirmed" @if($booking->status=='confirmed') selected @endif>Confirmed</option>
                    <option value="completed" @if($booking->status=='completed') selected @endif>Completed</option>
                    <option value="cancelled" @if($booking->status=='cancelled') selected @endif>Cancelled</option>
                </select>
            </div>
            <div class="space-y-2">
                <label class="block font-semibold mb-1">Payment Status</label>
                <select name="payment_status" class="w-full border rounded px-3 py-2" required>
                    <option value="pending" @if($booking->payment_status=='pending') selected @endif>Pending</option>
                    <option value="paid" @if($booking->payment_status=='paid') selected @endif>Paid</option>
                    <option value="failed" @if($booking->payment_status=='failed') selected @endif>Failed</option>
                </select>
            </div>
        </div>
        <div class="space-y-2 mt-4">
            <label class="block font-semibold mb-1">Payment Proof</label>
            @if($booking->payment_proof)
            <a href="{{ asset('storage/' . $booking->payment_proof) }}" target="_blank" class="block mt-2">
                <img src="{{ asset('storage/' . $booking->payment_proof) }}" alt="Payment Proof" class="w-full max-w-xs rounded-lg border shadow hover:scale-105 transition-transform duration-200" />
                <span class="text-xs text-blue-500 underline mt-1 inline-block">View Full Image</span>
            </a>
            @else
            <span class="text-gray-400">No payment proof uploaded.</span>
            @endif
        </div>
        <div class="flex gap-2 mt-4">
            <button type="submit" class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-6 py-2 rounded-lg font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition">Update</button>
            <a href="{{ route('admin.bookings.index') }}" class="px-6 py-2 rounded-lg border font-semibold text-pink-500 bg-white shadow">Cancel</a>
        </div>
    </form>
</div>
@endsection