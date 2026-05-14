@extends('layouts.admin')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-pink-50 via-purple-50 to-pink-100">
        <div class="container mx-auto px-4 py-8">
            <!-- Header -->
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1
                        class="text-3xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                        Edit Voucher
                    </h1>
                    <p class="text-gray-600 mt-2">Update voucher details and settings</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.voucher-management.show', $voucher) }}"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-500 text-white rounded-lg shadow hover:bg-blue-600 transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        View
                    </a>
                    <a href="{{ route('admin.voucher-management.index') }}"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-gray-500 text-white rounded-lg shadow-lg hover:bg-gray-600 transition-all duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Back to Vouchers
                    </a>
                </div>
            </div>

            <!-- Form -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-pink-100">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-pink-50 to-purple-50">
                    <h2 class="text-lg font-semibold text-gray-900">Update Voucher Details</h2>
                </div>

                <form method="POST" action="{{ route('admin.voucher-management.update', $voucher) }}" class="p-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Left Column -->
                        <div class="space-y-6">
                            <!-- Voucher Code -->
                            <div>
                                <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                                    Voucher Code *
                                </label>
                                <input type="text" id="code" name="code"
                                    value="{{ old('code', $voucher->code) }}"
                                    class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-colors {{ $errors->has('code') ? 'border-red-500' : 'border-gray-300' }}"
                                    placeholder="e.g., SUMMER25, WELCOME10" required>
                                @error('code')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Voucher Name -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Voucher Name *
                                </label>
                                <input type="text" id="name" name="name"
                                    value="{{ old('name', $voucher->name) }}"
                                    class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-colors {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }}"
                                    placeholder="e.g., Summer Special, Welcome Bonus" required>
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                    Description
                                </label>
                                <textarea id="description" name="description" rows="3"
                                    class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-colors {{ $errors->has('description') ? 'border-red-500' : 'border-gray-300' }}"
                                    placeholder="Describe the voucher and its terms...">{{ old('description', $voucher->description) }}</textarea>
                                @error('description')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Discount Type -->
                            <div>
                                <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                                    Discount Type *
                                </label>
                                <select id="type" name="type"
                                    class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-colors {{ $errors->has('type') ? 'border-red-500' : 'border-gray-300' }}"
                                    required>
                                    <option value="">Select discount type</option>
                                    <option value="percentage"
                                        {{ old('type', $voucher->type) === 'percentage' ? 'selected' : '' }}>Percentage (%)
                                    </option>
                                    <option value="fixed" {{ old('type', $voucher->type) === 'fixed' ? 'selected' : '' }}>
                                        Fixed Amount (IDR)</option>
                                </select>
                                @error('type')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Discount Value -->
                            <div>
                                <label for="value" class="block text-sm font-medium text-gray-700 mb-2">
                                    Discount Value *
                                </label>
                                <div class="relative">
                                    <input type="number" id="value" name="value"
                                        value="{{ old('value', $voucher->value) }}" step="0.01" min="0"
                                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-colors {{ $errors->has('value') ? 'border-red-500' : 'border-gray-300' }}"
                                        placeholder="Enter discount value" required>
                                    <div id="value-help" class="absolute right-3 top-3 text-gray-500 text-sm"></div>
                                </div>
                                <p class="mt-1 text-xs text-gray-500">
                                    For percentage: enter 10 for 10%, for fixed: enter amount in IDR
                                </p>
                                @error('value')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="space-y-6">
                            <!-- Minimum Amount -->
                            <div>
                                <label for="min_amount" class="block text-sm font-medium text-gray-700 mb-2">
                                    Minimum Order Amount (IDR)
                                </label>
                                <input type="number" id="min_amount" name="min_amount"
                                    value="{{ old('min_amount', $voucher->min_amount) }}" min="0"
                                    class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-colors {{ $errors->has('min_amount') ? 'border-red-500' : 'border-gray-300' }}"
                                    placeholder="0">
                                <p class="mt-1 text-xs text-gray-500">
                                    Set 0 for no minimum requirement
                                </p>
                                @error('min_amount')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Usage Limit -->
                            <div>
                                <label for="usage_limit" class="block text-sm font-medium text-gray-700 mb-2">
                                    Usage Limit
                                </label>
                                <input type="number" id="usage_limit" name="usage_limit"
                                    value="{{ old('usage_limit', $voucher->usage_limit) }}" min="1"
                                    class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-colors {{ $errors->has('usage_limit') ? 'border-red-500' : 'border-gray-300' }}"
                                    placeholder="Leave empty for unlimited">
                                <p class="mt-1 text-xs text-gray-500">
                                    Leave empty for unlimited usage. Current usage: {{ $voucher->used_count }}
                                </p>
                                @error('usage_limit')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Used Count (Read-only) -->
                            <div>
                                <label for="used_count" class="block text-sm font-medium text-gray-700 mb-2">
                                    Times Used (Read-only)
                                </label>
                                <input type="number" id="used_count" value="{{ $voucher->used_count }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 text-gray-500"
                                    readonly>
                                <p class="mt-1 text-xs text-gray-500">
                                    This field cannot be edited manually
                                </p>
                            </div>

                            <!-- Valid From -->
                            <div>
                                <label for="valid_from" class="block text-sm font-medium text-gray-700 mb-2">
                                    Valid From *
                                </label>
                                <input type="date" id="valid_from" name="valid_from"
                                    value="{{ old('valid_from', $voucher->valid_from ? \Carbon\Carbon::parse($voucher->valid_from)->format('Y-m-d') : '') }}"
                                    class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-colors {{ $errors->has('valid_from') ? 'border-red-500' : 'border-gray-300' }}"
                                    required>
                                @error('valid_from')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Valid Until -->
                            <div>
                                <label for="valid_until" class="block text-sm font-medium text-gray-700 mb-2">
                                    Valid Until *
                                </label>
                                <input type="date" id="valid_until" name="valid_until"
                                    value="{{ old('valid_until', $voucher->valid_until ? \Carbon\Carbon::parse($voucher->valid_until)->format('Y-m-d') : '') }}"
                                    class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-colors {{ $errors->has('valid_until') ? 'border-red-500' : 'border-gray-300' }}"
                                    required>
                                @error('valid_until')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Active Status -->
                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" name="active" value="1"
                                        {{ old('active', $voucher->active) ? 'checked' : '' }}
                                        class="w-4 h-4 text-pink-600 border-gray-300 rounded focus:ring-pink-500">
                                    <span class="ml-2 text-sm font-medium text-gray-700">Active</span>
                                </label>
                                <p class="mt-1 text-xs text-gray-500">
                                    Uncheck to deactivate this voucher
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                        <a href="{{ route('admin.voucher-management.index') }}"
                            class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                            Cancel
                        </a>
                        <button type="submit"
                            class="px-6 py-3 bg-gradient-to-r from-pink-500 to-purple-500 text-white rounded-lg shadow-lg hover:from-pink-600 hover:to-purple-600 transition-all duration-200 transform hover:scale-105">
                            Update Voucher
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const typeSelect = document.getElementById('type');
            const valueInput = document.getElementById('value');
            const valueHelp = document.getElementById('value-help');

            function updateValueHelper() {
                const type = typeSelect.value;
                if (type === 'percentage') {
                    valueHelp.textContent = '%';
                    valueInput.setAttribute('max', '100');
                } else if (type === 'fixed') {
                    valueHelp.textContent = 'IDR';
                    valueInput.removeAttribute('max');
                } else {
                    valueHelp.textContent = '';
                }
            }

            // Event listeners
            typeSelect.addEventListener('change', updateValueHelper);

            // Initialize
            updateValueHelper();
        });
    </script>
@endsection
