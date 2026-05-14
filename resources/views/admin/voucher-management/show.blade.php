@extends('layouts.admin')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-pink-50 via-purple-50 to-pink-100">
        <div class="container mx-auto px-4 py-8">
            <!-- Header -->
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1
                        class="text-3xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                        Voucher Details
                    </h1>
                    <p class="text-gray-600 mt-2">View and manage voucher information</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.voucher-management.edit', $voucher) }}"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-yellow-500 text-white rounded-lg shadow hover:bg-yellow-600 transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit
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

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Voucher Preview Card -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-pink-100 sticky top-6">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-pink-50 to-purple-50">
                            <h2 class="text-lg font-semibold text-gray-900">Voucher Preview</h2>
                        </div>

                        <div class="p-6">
                            <!-- Voucher Card Design -->
                            <div
                                class="bg-gradient-to-r from-pink-500 to-purple-600 rounded-xl p-6 text-white relative overflow-hidden">
                                <!-- Background Pattern -->
                                <div
                                    class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full transform translate-x-8 -translate-y-8">
                                </div>
                                <div
                                    class="absolute bottom-0 left-0 w-24 h-24 bg-white opacity-10 rounded-full transform -translate-x-6 translate-y-6">
                                </div>

                                <!-- Content -->
                                <div class="relative z-10">
                                    <div class="text-xs font-medium opacity-80 mb-2">CELINE BEAUTY SALON</div>
                                    <div class="text-2xl font-bold mb-1">{{ $voucher->code }}</div>
                                    <div class="text-sm opacity-90 mb-4">{{ $voucher->name }}</div>

                                    <div class="text-3xl font-bold mb-2">{{ $voucher->formatted_discount }}</div>

                                    <div class="text-xs opacity-80">
                                        @if ($voucher->min_amount > 0)
                                            Min. purchase: IDR {{ number_format($voucher->min_amount, 0, ',', '.') }}
                                        @else
                                            No minimum purchase
                                        @endif
                                    </div>

                                    <div class="text-xs opacity-80 mt-1">
                                        Valid until:
                                        @if ($voucher->valid_until)
                                            {{ \Carbon\Carbon::parse($voucher->valid_until)->format('d M Y') }}
                                        @else
                                            Not set
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="mt-4 flex justify-center">
                                @if ($voucher->active && $voucher->valid_until >= now())
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 8 8">
                                            <circle cx="4" cy="4" r="3" />
                                        </svg>
                                        Active
                                    </span>
                                @elseif(!$voucher->active)
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 8 8">
                                            <circle cx="4" cy="4" r="3" />
                                        </svg>
                                        Inactive
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 8 8">
                                            <circle cx="4" cy="4" r="3" />
                                        </svg>
                                        Expired
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Details Panel -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Basic Information -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-pink-100">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-pink-50 to-purple-50">
                            <h2 class="text-lg font-semibold text-gray-900">Basic Information</h2>
                        </div>

                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Voucher Code</label>
                                    <div class="text-lg font-semibold text-gray-900">{{ $voucher->code }}</div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Voucher Name</label>
                                    <div class="text-lg font-semibold text-gray-900">{{ $voucher->name }}</div>
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Description</label>
                                    <div class="text-gray-900">{{ $voucher->description ?: 'No description provided' }}
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Discount Type</label>
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $voucher->type === 'percentage' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                            {{ ucfirst($voucher->type) }}
                                        </span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Discount Value</label>
                                    <div class="text-lg font-semibold text-gray-900">{{ $voucher->formatted_discount }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Usage & Limits -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-pink-100">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-pink-50 to-purple-50">
                            <h2 class="text-lg font-semibold text-gray-900">Usage & Limits</h2>
                        </div>

                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Minimum Amount</label>
                                    <div class="text-lg font-semibold text-gray-900">
                                        @if ($voucher->min_amount > 0)
                                            IDR {{ number_format($voucher->min_amount, 0, ',', '.') }}
                                        @else
                                            No minimum
                                        @endif
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Usage Limit</label>
                                    <div class="text-lg font-semibold text-gray-900">
                                        {{ $voucher->usage_limit ?? 'Unlimited' }}
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Times Used</label>
                                    <div class="text-lg font-semibold text-gray-900">{{ $voucher->used_count }}</div>
                                </div>
                            </div>

                            @if ($voucher->usage_limit)
                                <div class="mt-4">
                                    <label class="block text-sm font-medium text-gray-500 mb-2">Usage Progress</label>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        @php
                                            $percentage = ($voucher->used_count / $voucher->usage_limit) * 100;
                                            $percentage = min(100, $percentage);
                                        @endphp
                                        <div class="bg-gradient-to-r from-pink-500 to-purple-500 h-2 rounded-full"
                                            style="width: {{ $percentage }}%"></div>
                                    </div>
                                    <div class="text-sm text-gray-500 mt-1">
                                        {{ $voucher->used_count }} of {{ $voucher->usage_limit }} uses
                                        ({{ number_format($percentage, 1) }}%)
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Validity Period -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-pink-100">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-pink-50 to-purple-50">
                            <h2 class="text-lg font-semibold text-gray-900">Validity Period</h2>
                        </div>

                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Valid From</label>
                                    <div class="text-lg font-semibold text-gray-900">
                                        @if ($voucher->valid_from)
                                            {{ \Carbon\Carbon::parse($voucher->valid_from)->format('d M Y') }}
                                        @else
                                            Not set
                                        @endif
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        @if ($voucher->valid_from)
                                            {{ \Carbon\Carbon::parse($voucher->valid_from)->diffForHumans() }}
                                        @endif
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Valid Until</label>
                                    <div class="text-lg font-semibold text-gray-900">
                                        @if ($voucher->valid_until)
                                            {{ \Carbon\Carbon::parse($voucher->valid_until)->format('d M Y') }}
                                        @else
                                            Not set
                                        @endif
                                    </div>
                                    <div
                                        class="text-sm {{ $voucher->valid_until && \Carbon\Carbon::parse($voucher->valid_until) < now() ? 'text-red-500' : 'text-gray-500' }}">
                                        @if ($voucher->valid_until)
                                            {{ \Carbon\Carbon::parse($voucher->valid_until)->diffForHumans() }}
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="border-t pt-4 space-y-3">
                                @php
                                    $now = now();
                                    $start = $voucher->valid_from ? Carbon\Carbon::parse($voucher->valid_from) : $now;
                                    $end = $voucher->valid_until ? Carbon\Carbon::parse($voucher->valid_until) : $now;
                                    $total = $end->diffInDays($start);
                                    $elapsed = max(0, min($total, $now->diffInDays($start)));
                                    $percentage = $total > 0 ? ($elapsed / $total) * 100 : 0;
                                @endphp
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-green-500 to-yellow-500 h-2 rounded-full"
                                        style="width: {{ $percentage }}%"></div>
                                </div>
                                <div class="text-sm text-gray-500 mt-1">
                                    {{ $elapsed }} of {{ $total }} days elapsed
                                    ({{ number_format($percentage, 1) }}%)
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-pink-100">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-pink-50 to-purple-50">
                            <h2 class="text-lg font-semibold text-gray-900">Actions</h2>
                        </div>

                        <div class="p-6">
                            <div class="flex flex-wrap gap-3">
                                <a href="{{ route('admin.voucher-management.edit', $voucher) }}"
                                    class="inline-flex items-center gap-2 px-4 py-2 bg-yellow-500 text-white rounded-lg shadow hover:bg-yellow-600 transition-all duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Edit Voucher
                                </a>

                                @if ($voucher->active)
                                    <form class="inline-block" method="POST"
                                        action="{{ route('admin.voucher-management.update', $voucher) }}"
                                        onsubmit="return confirm('Are you sure you want to deactivate this voucher?');">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="active" value="0">
                                        <input type="hidden" name="code" value="{{ $voucher->code }}">
                                        <input type="hidden" name="name" value="{{ $voucher->name }}">
                                        <input type="hidden" name="type" value="{{ $voucher->type }}">
                                        <input type="hidden" name="value" value="{{ $voucher->value }}">
                                        <input type="hidden" name="valid_from"
                                            value="{{ $voucher->valid_from ? \Carbon\Carbon::parse($voucher->valid_from)->format('Y-m-d') : '' }}">
                                        <input type="hidden" name="valid_until"
                                            value="{{ $voucher->valid_until ? \Carbon\Carbon::parse($voucher->valid_until)->format('Y-m-d') : '' }}">
                                        <button type="submit"
                                            class="inline-flex items-center gap-2 px-4 py-2 bg-orange-500 text-white rounded-lg shadow hover:bg-orange-600 transition-all duration-200">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Deactivate
                                        </button>
                                    </form>
                                @else
                                    <form class="inline-block" method="POST"
                                        action="{{ route('admin.voucher-management.update', $voucher) }}"
                                        onsubmit="return confirm('Are you sure you want to activate this voucher?');">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="active" value="1">
                                        <input type="hidden" name="code" value="{{ $voucher->code }}">
                                        <input type="hidden" name="name" value="{{ $voucher->name }}">
                                        <input type="hidden" name="type" value="{{ $voucher->type }}">
                                        <input type="hidden" name="value" value="{{ $voucher->value }}">
                                        <input type="hidden" name="valid_from"
                                            value="{{ $voucher->valid_from ? \Carbon\Carbon::parse($voucher->valid_from)->format('Y-m-d') : '' }}">
                                        <input type="hidden" name="valid_until"
                                            value="{{ $voucher->valid_until ? \Carbon\Carbon::parse($voucher->valid_until)->format('Y-m-d') : '' }}">
                                        <button type="submit"
                                            class="inline-flex items-center gap-2 px-4 py-2 bg-green-500 text-white rounded-lg shadow hover:bg-green-600 transition-all duration-200">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Activate
                                        </button>
                                    </form>
                                @endif

                                <form class="inline-block" method="POST"
                                    action="{{ route('admin.voucher-management.destroy', $voucher) }}"
                                    onsubmit="return confirm('Are you sure you want to delete this voucher? This action cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-flex items-center gap-2 px-4 py-2 bg-red-500 text-white rounded-lg shadow hover:bg-red-600 transition-all duration-200">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Delete Voucher
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
