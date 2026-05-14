@extends('layouts.admin')
@section('admin_back')
{{-- tombol back dihilangkan --}}
@endsection
@section('content')
<div x-data="{ showEdit: false, showAdd: false, editMethod: null }" @keydown.escape.window="showEdit=false; showAdd=false" class="relative">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">Manage Payment Methods</h1>
        <button @click="showAdd=true" class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-4 py-2 rounded-lg font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition">+ Add Payment Method</button>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($paymentMethods as $method)
            <div class="rounded-xl border border-pink-100 shadow p-4 bg-white flex flex-col gap-2">
                <div class="flex justify-between items-center">
                    <span class="inline-block bg-pink-100 text-pink-600 px-2 py-0.5 rounded-full text-xs font-semibold">{{ $method->name }}</span>
                    <span class="inline-block bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full text-xs font-semibold">{{ $method->icon }}</span>
                </div>
                <div class="flex flex-wrap gap-2 text-xs">
                    <div><span class="font-semibold">Description:</span> <span class="inline-block bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-xs font-semibold">{{ $method->description }}</span></div>
                    <div><span class="font-semibold">Account Number:</span> <span class="inline-block bg-gray-100 text-gray-700 px-2 py-0.5 rounded-full text-xs font-semibold">{{ $method->account_number }}</span></div>
                    <div><span class="font-semibold">Account Name:</span> <span class="inline-block bg-gray-100 text-gray-700 px-2 py-0.5 rounded-full text-xs font-semibold">{{ $method->account_name }}</span></div>
                </div>
                @if($method->qr_code)
                <div class="flex items-center gap-2 mt-1">
                    <img src="/storage/{{ $method->qr_code }}" alt="QR Code" class="w-12 h-12 object-contain rounded-xl shadow hover:scale-110 transition-transform duration-200 mx-auto">
                </div>
                @endif
                <div class="flex flex-wrap gap-2 mt-2">
                    <button data-method-json='@json($method)' @click="showEdit=true; editMethod = JSON.parse($el.getAttribute('data-method-json'))" class="inline-flex items-center gap-1 bg-gradient-to-r from-pink-500 to-purple-500 text-white px-4 py-1 rounded-full font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition text-xs">
                        <svg class='w-4 h-4' fill='none' stroke='currentColor' stroke-width='2' viewBox='0 0 24 24'>
                            <path d='M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 112.828 2.828L11.828 15.828a2 2 0 01-2.828 0L9 13zm-6 6h6v-2a2 2 0 012-2h2a2 2 0 012 2v2h6' />
                        </svg>Edit
                    </button>
                    <form action="{{ route('admin.payment-methods.destroy', $method->id) }}" method="POST" onsubmit="return confirm('Delete this payment method?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1 bg-red-100 text-red-700 px-4 py-1 rounded-full font-semibold shadow hover:bg-red-200 transition text-xs">
                            <svg class='w-4 h-4' fill='none' stroke='currentColor' stroke-width='2' viewBox='0 0 24 24'>
                                <path d='M6 18L18 6M6 6l12 12' />
                            </svg>Delete
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="text-center text-gray-400 py-8">No payment methods found.</div>
            @endforelse
        </div>
    </div>
    <!-- Modal Edit Payment Method -->
    <div x-show="showEdit" style="display: none" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-30">
        <div @click.away="showEdit=false" class="bg-white rounded-xl shadow-lg p-8 w-full max-w-lg relative">
            <h2 class="text-lg font-bold mb-4">Edit Payment Method</h2>
            <form :action="`/admin/payment-methods/${editMethod.id}`" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" name="name" x-model="editMethod.name" class="mt-1 block w-full rounded border-gray-300" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Icon</label>
                    <input type="text" name="icon" x-model="editMethod.icon" class="mt-1 block w-full rounded border-gray-300" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <input type="text" name="description" x-model="editMethod.description" class="mt-1 block w-full rounded border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Account Number</label>
                    <input type="text" name="account_number" x-model="editMethod.account_number" class="mt-1 block w-full rounded border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Account Name</label>
                    <input type="text" name="account_name" x-model="editMethod.account_name" class="mt-1 block w-full rounded border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">QR Code (replace)</label>
                    <input type="file" name="qr_code" class="mt-1 block w-full rounded border-gray-300">
                </div>
                <div class="flex justify-end gap-2 mt-6">
                    <button type="button" @click="showEdit=false" class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded bg-gradient-to-r from-pink-500 to-purple-500 text-white font-semibold hover:from-pink-600 hover:to-purple-700">Save</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal Add Payment Method -->
    <div x-show="showAdd" style="display: none" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-30">
        <div @click.away="showAdd=false" class="bg-white rounded-xl shadow-lg p-8 w-full max-w-lg relative">
            <h2 class="text-lg font-bold mb-4">Add Payment Method</h2>
            <form action="{{ route('admin.payment-methods.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" name="name" class="mt-1 block w-full rounded border-gray-300" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Icon</label>
                    <input type="text" name="icon" class="mt-1 block w-full rounded border-gray-300" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <input type="text" name="description" class="mt-1 block w-full rounded border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Account Number</label>
                    <input type="text" name="account_number" class="mt-1 block w-full rounded border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Account Name</label>
                    <input type="text" name="account_name" class="mt-1 block w-full rounded border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">QR Code</label>
                    <input type="file" name="qr_code" class="mt-1 block w-full rounded border-gray-300">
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