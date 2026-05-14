@extends('layouts.admin')
@section('content')
<div x-data="{ showEdit: false, showAdd: false, editSetting: null }" @keydown.escape.window="showEdit=false; showAdd=false" class="relative space-y-8">
    
    <!-- Page Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">Settings</h1>
            <p class="text-sm text-gray-500 mt-1">Manage your application configuration</p>
        </div>
        <button @click="showAdd=true" class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-4 py-2 rounded-lg font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
            Add Setting
        </button>
    </div>

    <!-- Midtrans Payment Gateway -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-800">Midtrans Payment Gateway</h2>
                <p class="text-sm text-gray-500">API credentials for online payment processing</p>
            </div>
        </div>
        <form action="{{ route('admin.settings.midtrans.update') }}" method="POST" class="p-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Environment</label>
                    <select name="midtrans_environment" class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 py-2.5">
                        <option value="sandbox" {{ ($midtransSettings['midtrans_environment'] ?? 'sandbox') === 'sandbox' ? 'selected' : '' }}>🧪 Sandbox (Testing)</option>
                        <option value="production" {{ ($midtransSettings['midtrans_environment'] ?? '') === 'production' ? 'selected' : '' }}>🚀 Production (Live)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Merchant ID</label>
                    <input type="text" name="midtrans_merchant_id" value="{{ $midtransSettings['midtrans_merchant_id'] ?? '' }}" class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 py-2.5" placeholder="G-xxxxx">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Server Key</label>
                    <input type="password" name="midtrans_server_key" value="{{ $midtransSettings['midtrans_server_key'] ?? '' }}" class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 py-2.5" placeholder="SB-Mid-server-xxxxx">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Client Key</label>
                    <input type="password" name="midtrans_client_key" value="{{ $midtransSettings['midtrans_client_key'] ?? '' }}" class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 py-2.5" placeholder="SB-Mid-client-xxxxx">
                </div>
            </div>
            <div class="mt-5 flex items-center justify-between">
                <button type="submit" class="bg-gradient-to-r from-blue-500 to-cyan-500 text-white px-6 py-2.5 rounded-xl font-semibold shadow hover:from-blue-600 hover:to-cyan-600 transition">Save Midtrans Settings</button>
                <span class="text-xs text-gray-400">Webhook: <code class="bg-gray-100 px-2 py-1 rounded text-gray-600">{{ url('/api/midtrans/notification') }}</code></span>
            </div>
        </form>
    </div>

    <!-- General Settings -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h2 class="text-lg font-bold text-gray-800">General Settings</h2>
            <p class="text-sm text-gray-500">Site configuration and preferences</p>
        </div>
        <div class="p-6">
            <div class="divide-y divide-gray-100">
                @forelse($settings->whereNotIn('key', ['midtrans_server_key', 'midtrans_client_key', 'midtrans_merchant_id', 'midtrans_environment']) as $setting)
                <div class="flex items-center justify-between py-4 first:pt-0 last:pb-0">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-800">{{ $setting->key }}</p>
                        <p class="text-sm text-gray-500 truncate">{{ $setting->value }}</p>
                    </div>
                    <div class="flex items-center gap-2 ml-4">
                        <button onclick="navigator.clipboard.writeText('{{ $setting->value }}')" class="p-2 text-gray-400 hover:text-blue-500 hover:bg-blue-50 rounded-lg transition" title="Copy">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>
                        </button>
                        <button data-setting-json='@json($setting)' @click="showEdit=true; editSetting = JSON.parse($el.getAttribute('data-setting-json'))" class="p-2 text-gray-400 hover:text-pink-500 hover:bg-pink-50 rounded-lg transition" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </button>
                    </div>
                </div>
                @empty
                <div class="text-center text-gray-400 py-8">No settings found.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Payment Methods Link -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-gray-800">Payment Methods</h2>
            <p class="text-sm text-gray-500">Manage available payment options for customers</p>
        </div>
        <a href="{{ route('admin.payment-methods.index') }}" class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-5 py-2.5 rounded-xl font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition flex items-center gap-2">
            Manage
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>

    <!-- Modal Edit Setting -->
    <div x-show="showEdit" style="display: none" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
        <div @click.away="showEdit=false" class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md relative">
            <h2 class="text-lg font-bold mb-4">Edit Setting</h2>
            <form :action="`/admin/settings/${editSetting.id}`" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Key</label>
                    <input type="text" name="key" x-model="editSetting.key" class="w-full rounded-xl border-gray-200 bg-gray-50 py-2.5" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Value</label>
                    <input type="text" name="value" x-model="editSetting.value" class="w-full rounded-xl border-gray-200 focus:border-pink-500 focus:ring-pink-500 py-2.5" required>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="showEdit=false" class="px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 font-medium transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-pink-500 to-purple-500 text-white font-semibold hover:from-pink-600 hover:to-purple-700 transition">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Add Setting -->
    <div x-show="showAdd" style="display: none" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
        <div @click.away="showAdd=false" class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md relative">
            <h2 class="text-lg font-bold mb-4">Add Setting</h2>
            <form action="{{ url('/admin/settings') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Key</label>
                    <input type="text" name="key" class="w-full rounded-xl border-gray-200 focus:border-pink-500 focus:ring-pink-500 py-2.5" placeholder="setting_key" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Value</label>
                    <input type="text" name="value" class="w-full rounded-xl border-gray-200 focus:border-pink-500 focus:ring-pink-500 py-2.5" placeholder="setting_value" required>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="showAdd=false" class="px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 font-medium transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-pink-500 to-purple-500 text-white font-semibold hover:from-pink-600 hover:to-purple-700 transition">Add</button>
                </div>
            </form>
        </div>
    </div>

    @if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({ icon: 'success', title: 'Success', text: @json(session('success')), timer: 1800, showConfirmButton: false });
        });
    </script>
    @endif
</div>
@endsection
