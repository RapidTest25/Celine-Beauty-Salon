@extends('layouts.admin')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-pink-50 via-purple-50 to-pink-100">
        <div class="container mx-auto px-4 py-8">
            <!-- Header -->
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1
                        class="text-3xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                        Create New Voucher
                    </h1>
                    <p class="text-gray-600 mt-2">Add a new discount voucher or promotional code</p>
                </div>
                <a href="{{ route('admin.voucher-management.index') }}"
                    class="inline-flex items-center gap-2 px-6 py-3 bg-gray-500 text-white rounded-lg shadow-lg hover:bg-gray-600 transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Vouchers
                </a>
            </div>

            <!-- Form -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-pink-100">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-pink-50 to-purple-50">
                    <h2 class="text-lg font-semibold text-gray-900">Voucher Details</h2>
                </div>

                <form method="POST" action="{{ route('admin.voucher-management.store') }}" class="p-6">
                    @csrf

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Left Column -->
                        <div class="space-y-6">
                            <!-- Voucher Code -->
                            <div>
                                <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                                    Voucher Code *
                                </label>
                                <input type="text" id="code" name="code" value="{{ old('code') }}"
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
                                <input type="text" id="name" name="name" value="{{ old('name') }}"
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
                                    placeholder="Describe the voucher and its terms...">{{ old('description') }}</textarea>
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
                                    <option value="percentage" {{ old('type') === 'percentage' ? 'selected' : '' }}>
                                        Percentage (%)</option>
                                    <option value="fixed" {{ old('type') === 'fixed' ? 'selected' : '' }}>Fixed Amount
                                        (IDR)</option>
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
                                    <input type="number" id="value" name="value" value="{{ old('value') }}"
                                        step="0.01" min="0"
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
                                <input type="number" id="min_amount" name="min_amount" value="{{ old('min_amount', 0) }}"
                                    min="0"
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
                                <input type="number" id="usage_limit" name="usage_limit" value="{{ old('usage_limit') }}"
                                    min="1"
                                    class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-colors {{ $errors->has('usage_limit') ? 'border-red-500' : 'border-gray-300' }}"
                                    placeholder="Leave empty for unlimited">
                                <p class="mt-1 text-xs text-gray-500">
                                    Leave empty for unlimited usage
                                </p>
                                @error('usage_limit')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Valid From -->
                            <div>
                                <label for="valid_from" class="block text-sm font-medium text-gray-700 mb-2">
                                    Valid From *
                                </label>
                                <input type="date" id="valid_from" name="valid_from"
                                    value="{{ old('valid_from', date('Y-m-d')) }}"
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
                                    value="{{ old('valid_until') }}"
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
                                        {{ old('active', true) ? 'checked' : '' }}
                                        class="w-4 h-4 text-pink-600 border-gray-300 rounded focus:ring-pink-500">
                                    <span class="ml-2 text-sm font-medium text-gray-700">Active</span>
                                </label>
                                <p class="mt-1 text-xs text-gray-500">
                                    Uncheck to create voucher as inactive
                                </p>
                            </div>

                            <!-- Preview Card -->
                            <div class="bg-gradient-to-r from-pink-50 to-purple-50 rounded-lg p-4 border border-pink-200">
                                <h3 class="text-sm font-medium text-gray-700 mb-3">Preview</h3>
                                <div id="voucher-preview"
                                    class="bg-white rounded-lg p-4 border-2 border-dashed border-pink-300">
                                    <div class="text-center">
                                        <div class="text-lg font-bold text-pink-600" id="preview-code">VOUCHER CODE</div>
                                        <div class="text-sm text-gray-600" id="preview-name">Voucher Name</div>
                                        <div class="text-xl font-bold text-purple-600 mt-2" id="preview-value">--</div>
                                        <div class="text-xs text-gray-500 mt-1" id="preview-description">Description will
                                            appear here</div>
                                    </div>
                                </div>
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
                            Create Voucher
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

            // Preview elements
            const previewCode = document.getElementById('preview-code');
            const previewName = document.getElementById('preview-name');
            const previewValue = document.getElementById('preview-value');
            const previewDescription = document.getElementById('preview-description');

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
                updatePreview();
            }

            function updatePreview() {
                const code = document.getElementById('code').value || 'VOUCHER CODE';
                const name = document.getElementById('name').value || 'Voucher Name';
                const type = typeSelect.value;
                const value = valueInput.value;
                const description = document.getElementById('description').value || 'Description will appear here';

                previewCode.textContent = code;
                previewName.textContent = name;
                previewDescription.textContent = description;

                if (type && value) {
                    if (type === 'percentage') {
                        previewValue.textContent = value + '% OFF';
                    } else if (type === 'fixed') {
                        previewValue.textContent = 'IDR ' + Number(value).toLocaleString('id-ID') + ' OFF';
                    }
                } else {
                    previewValue.textContent = '--';
                }
            }

            // Event listeners
            typeSelect.addEventListener('change', updateValueHelper);

            document.getElementById('code').addEventListener('input', updatePreview);
            document.getElementById('name').addEventListener('input', updatePreview);
            document.getElementById('description').addEventListener('input', updatePreview);
            valueInput.addEventListener('input', updatePreview);

            // Initialize
            updateValueHelper();
            updatePreview();
        });
    </script>
@endsection
