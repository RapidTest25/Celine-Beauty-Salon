@extends('layouts.admin')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="space-y-8">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Voucher Management</h1>
                    <p class="mt-2 text-gray-600">Manage and track your salon vouchers</p>
                </div>
                <div class="mt-4 sm:mt-0">
                    <a href="{{ route('admin.voucher-management.create') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-pink-500 to-purple-500 text-white rounded-lg shadow hover:from-pink-600 hover:to-purple-600 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Create New Voucher
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white rounded-xl shadow-lg p-6 border border-pink-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Total Vouchers</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $vouchers->count() }}</p>
                        </div>
                        <div class="bg-pink-100 p-3 rounded-full">
                            <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 713 12V7a4 4 0 714-4z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border border-green-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Active Vouchers</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $vouchers->where('active', true)->count() }}</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border border-yellow-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Total Usage</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $vouchers->sum('used_count') }}</p>
                        </div>
                        <div class="bg-yellow-100 p-3 rounded-full">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border border-red-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Expired</p>
                            <p class="text-2xl font-bold text-gray-900">
                                {{ $vouchers->where('valid_until', '<', now())->count() }}</p>
                        </div>
                        <div class="bg-red-100 p-3 rounded-full">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Voucher Cards Grid -->
            <div class="space-y-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-gray-900">All Vouchers</h2>
                    <div class="text-sm text-gray-500">
                        {{ $vouchers->count() }} voucher(s) found
                    </div>
                </div>

                @if ($vouchers->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($vouchers as $voucher)
                            <div
                                class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-xl transition-all duration-300">
                                <!-- Card Header -->
                                <div
                                    class="relative bg-gradient-to-r {{ $voucher->type === 'percentage' ? 'from-blue-500 to-blue-600' : 'from-green-500 to-green-600' }} px-6 py-4 text-white">
                                    <!-- Status Badge -->
                                    <div class="absolute top-2 right-2">
                                        @if ($voucher->active && $voucher->valid_until >= now())
                                            <span
                                                class="bg-green-100 text-green-800 text-xs font-medium px-2 py-1 rounded-full">
                                                Active
                                            </span>
                                        @elseif(!$voucher->active)
                                            <span
                                                class="bg-red-100 text-red-800 text-xs font-medium px-2 py-1 rounded-full">
                                                Inactive
                                            </span>
                                        @else
                                            <span
                                                class="bg-gray-100 text-gray-800 text-xs font-medium px-2 py-1 rounded-full">
                                                Expired
                                            </span>
                                        @endif
                                    </div>

                                    <div class="pr-16">
                                        <h3 class="text-lg font-semibold mb-1">{{ $voucher->name }}</h3>
                                        <div class="text-2xl font-bold">{{ $voucher->formatted_discount }}</div>
                                        <div class="text-xs opacity-80 uppercase tracking-wide">
                                            {{ ucfirst($voucher->type) }} Discount
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Body -->
                                <div class="p-6">
                                    <!-- Voucher Code -->
                                    <div class="mb-4">
                                        <div class="bg-gray-100 rounded-lg px-3 py-2 text-center">
                                            <div class="text-xs text-gray-500 mb-1">Code</div>
                                            <div class="font-mono font-bold text-gray-900">{{ $voucher->code }}</div>
                                        </div>
                                    </div>

                                    <!-- Description -->
                                    @if ($voucher->description)
                                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $voucher->description }}</p>
                                    @endif

                                    <!-- Details Grid -->
                                    <div class="grid grid-cols-2 gap-4 mb-4 text-sm">
                                        <div>
                                            <span class="text-gray-500">Usage:</span>
                                            <div class="font-semibold">
                                                {{ $voucher->used_count }}/{{ $voucher->usage_limit ?? '∞' }}</div>
                                        </div>
                                        <div>
                                            <span class="text-gray-500">Valid Until:</span>
                                            <div class="font-semibold">
                                                {{ $voucher->valid_until ? \Carbon\Carbon::parse($voucher->valid_until)->format('d M Y') : 'Not set' }}
                                            </div>
                                        </div>
                                        @if ($voucher->min_amount > 0)
                                            <div class="col-span-2">
                                                <span class="text-gray-500">Min. Amount:</span>
                                                <div class="font-semibold">Rp
                                                    {{ number_format($voucher->min_amount, 0, ',', '.') }}</div>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="flex items-center justify-between space-x-2">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('admin.voucher-management.show', $voucher) }}"
                                                class="p-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors"
                                                title="View Details">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>
                                            <a href="{{ route('admin.voucher-management.edit', $voucher) }}"
                                                class="p-2 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 transition-colors"
                                                title="Edit Voucher">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                        </div>

                                        <form class="inline-block" method="POST"
                                            action="{{ route('admin.voucher-management.destroy', $voucher) }}"
                                            onsubmit="return confirm('Are you sure you want to delete this voucher? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors"
                                                title="Delete Voucher">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                        <svg class="w-16 h-16 text-gray-400 mb-4 mx-auto" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 713 12V7a4 4 0 714-4z" />
                        </svg>
                        <h3 class="text-xl font-medium text-gray-900 mb-3">No vouchers found</h3>
                        <p class="text-gray-500 mb-6">Get started by creating your first voucher.</p>
                        <a href="{{ route('admin.voucher-management.create') }}"
                            class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-pink-500 to-purple-500 text-white rounded-lg shadow hover:from-pink-600 hover:to-purple-600 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Create Your First Voucher
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 5000)"
            class="fixed top-4 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 5000)"
            class="fixed top-4 right-4 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg">
            {{ session('error') }}
        </div>
    @endif
@endsection
