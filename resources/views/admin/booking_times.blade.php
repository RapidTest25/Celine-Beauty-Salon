@extends('layouts.admin')
@section('admin_back')
<a href="{{ route('dashboard.admin') }}" class="border border-gray-300 rounded-lg px-5 py-2 flex items-center gap-2 text-gray-700 hover:bg-gray-100">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path d="M15 19l-7-7 7-7" />
    </svg>
    Back to Admin
</a>
@endsection
@section('content')
<div x-data="{ showEdit: false, showAdd: false, editTime: null }" @keydown.escape.window="showEdit=false; showAdd=false" class="relative">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">Manage Booking Times</h1>
        <button @click="showAdd=true" class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-4 py-2 rounded-lg font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition">+ Add Time</button>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <table class="min-w-full divide-y divide-gray-200">
            <thead>
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Active</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($bookingTimes as $time)
                <tr>
                    <td class="px-4 py-2 font-semibold">{{ $time->time }}</td>
                    <td class="px-4 py-2">
                        @if($time->active)
                        <span class="inline-block px-2 py-1 bg-green-100 text-green-700 rounded text-xs">Active</span>
                        @else
                        <span class="inline-block px-2 py-1 bg-gray-100 text-gray-500 rounded text-xs">Inactive</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 flex gap-2">
                        <button data-time-json='@json($time)' @click="showEdit=true; editTime = JSON.parse($el.getAttribute('data-time-json'))" class="flex items-center gap-1 px-3 py-1 bg-purple-100 text-purple-700 rounded-lg shadow hover:bg-purple-200 transition font-semibold">
                            <svg class='w-4 h-4' fill='none' stroke='currentColor' stroke-width='2' viewBox='0 0 24 24'>
                                <path d='M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 112.828 2.828L11.828 15.828a2 2 0 01-2.828 0L9 13zm-6 6h6v-2a2 2 0 012-2h2a2 2 0 012 2v2h6' />
                            </svg>Edit
                        </button>
                        <form action="{{ route('admin.booking-times.destroy', $time->id) }}" method="POST" onsubmit="return confirm('Delete this time slot?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="flex items-center gap-1 px-3 py-1 bg-red-100 text-red-700 rounded-lg shadow hover:bg-red-200 transition font-semibold">
                                <svg class='w-4 h-4' fill='none' stroke='currentColor' stroke-width='2' viewBox='0 0 24 24'>
                                    <path d='M6 18L18 6M6 6l12 12' />
                                </svg>Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center text-gray-400 py-8">No booking times found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <!-- Modal Edit Time -->
    <div x-show="showEdit" style="display: none" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-30">
        <div @click.away="showEdit=false" class="bg-white rounded-xl shadow-lg p-8 w-full max-w-md relative">
            <h2 class="text-lg font-bold mb-4">Edit Booking Time</h2>
            <form :action="`/admin/booking-times/${editTime.id}`" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label class="block text-sm font-medium text-gray-700">Time (e.g. 09:00)</label>
                    <input type="text" name="time" x-model="editTime.time" class="mt-1 block w-full rounded border-gray-300" required>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="active" x-model="editTime.active" :checked="editTime.active" class="rounded border-gray-300">
                    <label class="text-sm">Active</label>
                </div>
                <div class="flex justify-end gap-2 mt-6">
                    <button type="button" @click="showEdit=false" class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded bg-gradient-to-r from-pink-500 to-purple-500 text-white font-semibold hover:from-pink-600 hover:to-purple-700">Save</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal Add Time -->
    <div x-show="showAdd" style="display: none" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-30">
        <div @click.away="showAdd=false" class="bg-white rounded-xl shadow-lg p-8 w-full max-w-md relative">
            <h2 class="text-lg font-bold mb-4">Add Booking Time</h2>
            <form action="{{ route('admin.booking-times.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700">Time (e.g. 09:00)</label>
                    <input type="text" name="time" class="mt-1 block w-full rounded border-gray-300" required>
                </div>
                <div class="flex items-center gap-2">
                    <input type="hidden" name="active" value="0">
                    <input type="checkbox" name="active" value="1" checked class="rounded border-gray-300">
                    <label class="text-sm">Active</label>
                </div>
                <div class="flex justify-end gap-2 mt-6">
                    <button type="button" @click="showAdd=false" class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded bg-gradient-to-r from-pink-500 to-purple-500 text-white font-semibold hover:from-pink-600 hover:to-purple-700">Add</button>
                </div>
            </form>
        </div>
    </div>
    <!-- SweetAlert Success -->
    @if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: @json(session('success')),
                timer: 1800,
                showConfirmButton: false
            });
        });
    </script>
    @endif
</div>
@endsection