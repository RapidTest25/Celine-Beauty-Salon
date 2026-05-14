@extends('layouts.admin')
@section('admin_back')
{{-- tombol back dihilangkan --}}
@endsection
@section('content')
<div x-data="{ showEdit: false, showAdd: false, editSetting: null }" @keydown.escape.window="showEdit=false; showAdd=false" class="relative">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">Manage Settings</h1>
        <button @click="showAdd=true" class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-4 py-2 rounded-lg font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition">+ Add Setting</button>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($settings as $setting)
            <div class="rounded-xl border border-pink-100 shadow p-4 bg-white flex flex-col gap-2">
                <div class="flex justify-between items-center">
                    <span class="inline-block bg-pink-100 text-pink-600 px-2 py-0.5 rounded-full text-xs font-semibold">{{ $setting->key }}</span>
                    <button onclick="navigator.clipboard.writeText('{{ $setting->value }}')" class="inline-flex items-center gap-1 bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-xs font-semibold hover:bg-blue-200 transition">Copy</button>
                </div>
                <div class="flex flex-wrap gap-2 text-xs">
                    <div><span class="font-semibold">Value:</span> <span class="inline-block bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full text-xs font-semibold">{{ $setting->value }}</span></div>
                </div>
                <div class="flex flex-wrap gap-2 mt-2">
                    <button data-setting-json='@json($setting)' @click="showEdit=true; editSetting = JSON.parse($el.getAttribute('data-setting-json'))" class="inline-flex items-center gap-1 bg-gradient-to-r from-pink-500 to-purple-500 text-white px-4 py-1 rounded-full font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition text-xs"><svg class='w-4 h-4' fill='none' stroke='currentColor' stroke-width='2' viewBox='0 0 24 24'>
                            <path d='M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 112.828 2.828L11.828 15.828a2 2 0 01-2.828 0L9 13zm-6 6h6v-2a2 2 0 012-2h2a2 2 0 012 2v2h6' />
                        </svg>Edit</button>
                </div>
            </div>
            @empty
            <div class="text-center text-gray-400 py-8">No settings found.</div>
            @endforelse
        </div>
    </div>
    <!-- Card Payment Method Management -->
    <div class="mt-10">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">Manage Payment Methods</h2>
            <a href="{{ route('admin.payment-methods.index') }}" class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-4 py-2 rounded-lg font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition">Go to Payment Methods</a>
        </div>
        <p class="text-gray-600 mb-2">Add, edit, or delete payment methods for user bookings.</p>
    </div>
    <!-- Modal Edit Setting -->
    <div x-show="showEdit" style="display: none" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-30">
        <div @click.away="showEdit=false" class="bg-white rounded-xl shadow-lg p-8 w-full max-w-md relative">
            <h2 class="text-lg font-bold mb-4">Edit Setting</h2>
            <form :action="`/admin/settings/${editSetting.id}`" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label class="block text-sm font-medium text-gray-700">Key</label>
                    <input type="text" name="key" x-model="editSetting.key" class="mt-1 block w-full rounded border-gray-300" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Value</label>
                    <input type="text" name="value" x-model="editSetting.value" class="mt-1 block w-full rounded border-gray-300" required>
                </div>
                <div class="flex justify-end gap-2 mt-6">
                    <button type="button" @click="showEdit=false" class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded bg-gradient-to-r from-pink-500 to-purple-500 text-white font-semibold hover:from-pink-600 hover:to-purple-700">Save</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal Add Setting -->
    <div x-show="showAdd" style="display: none" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-30">
        <div @click.away="showAdd=false" class="bg-white rounded-xl shadow-lg p-8 w-full max-w-md relative">
            <h2 class="text-lg font-bold mb-4">Add Setting</h2>
            <form action="{{ url('/admin/settings') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700">Key</label>
                    <input type="text" name="key" class="mt-1 block w-full rounded border-gray-300" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Value</label>
                    <input type="text" name="value" class="mt-1 block w-full rounded border-gray-300" required>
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