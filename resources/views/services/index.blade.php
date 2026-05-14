@extends('layouts.admin')

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('content')
    <div x-data="serviceModal()">
        <div class="w-full flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
            <h1 class="text-2xl font-extrabold bg-gradient-to-r from-pink-500 to-purple-500 bg-clip-text text-transparent">
                Manage Services</h1>
            <div class="flex-shrink-0 flex justify-end w-full sm:w-auto">
                <button @click="showAddServiceModal = true" type="button"
                    class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-500 to-purple-500 text-white px-5 py-2 rounded-xl font-bold shadow hover:from-pink-600 hover:to-purple-700 transition text-base">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 4v16m8-8H4" />
                    </svg>
                    Add Service
                </button>
            </div>
        </div>
        @if (session('success'))
            <div class="mb-4 text-green-600">{{ session('success') }}</div>
        @endif
        <div class="bg-white rounded-xl shadow p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($services as $service)
                    <div class="rounded-xl border border-pink-100 shadow p-4 bg-white flex flex-col gap-2">
                        <div class="flex justify-between items-center">
                            <div class="font-bold text-pink-600">{{ $service->name }}</div>
                            <span
                                class="inline-block bg-pink-100 text-pink-600 px-2 py-0.5 rounded-full text-xs font-semibold">{{ $service->category }}</span>
                        </div>
                        <div class="flex flex-wrap gap-2 text-xs">
                            <div><span class="font-semibold">Price:</span> <span
                                    class="inline-block bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full text-xs font-semibold">Rp{{ number_format($service->price) }}</span>
                            </div>
                            <div><span class="font-semibold">Duration:</span> <span
                                    class="inline-block bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-xs font-semibold">{{ $service->duration }}
                                    min</span></div>
                            <div><span class="font-semibold">Home Service:</span>
                                @if ($service->home_service)
                                    <span
                                    class="inline-block bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs font-semibold">Yes</span>@else<span
                                        class="inline-block bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full text-xs font-semibold">No</span>
                                @endif
                            </div>
                        </div>
                        @if ($service->image)
                            <div class="flex items-center gap-2 mt-1">
                                <img src="{{ asset('storage/' . (str_contains($service->image, '/') ? $service->image : 'services/' . $service->image)) }}" alt="Service Image"
                                    class="w-16 h-16 object-cover rounded-xl shadow hover:scale-110 transition-transform duration-200">
                            </div>
                        @endif
                        <div class="flex flex-wrap gap-2 mt-2">
                            <a href="{{ route('admin.services.edit', $service) }}"
                                class="inline-flex items-center gap-1 bg-gradient-to-r from-pink-500 to-purple-500 text-white px-4 py-1 rounded-full font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition text-xs">Edit</a>
                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST"
                                onsubmit="return confirm('Delete this service?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center gap-1 bg-red-100 text-red-600 px-4 py-1 rounded-full font-semibold shadow hover:bg-red-200 transition text-xs">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-400 py-8">No services found.</div>
                @endforelse
            </div>
        </div>

        <!-- Modal Overlay -->
        <div x-show="showAddServiceModal" class="fixed inset-0 bg-black bg-opacity-40 z-50 flex items-center justify-center"
            style="display: none;">
            <div @click.away="showAddServiceModal = false"
                class="bg-white rounded-xl shadow-lg max-w-lg w-full p-8 relative z-50">
                <button @click="showAddServiceModal = false"
                    class="absolute top-2 right-2 text-gray-400 hover:text-pink-500 text-2xl">&times;</button>
                <h2
                    class="text-xl font-bold mb-4 bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                    Add New Service</h2>
                <template x-if="errorMsg">
                    <div class="mb-4 text-red-600" x-text="errorMsg"></div>
                </template>
                <form @submit.prevent="submitService" x-ref="addServiceForm" enctype="multipart/form-data">
                    <div class="space-y-2 mb-2">
                        <label class="block font-semibold mb-1">Service Name</label>
                        <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div class="space-y-2 mb-2">
                        <label class="block font-semibold mb-1">Description</label>
                        <textarea name="description" class="w-full border rounded px-3 py-2" rows="3" required></textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="space-y-2">
                            <label class="block font-semibold mb-1">Salon Price (Rp)</label>
                            <input type="number" name="price" class="w-full border rounded px-3 py-2" required>
                        </div>
                        <div class="space-y-2">
                            <label class="block font-semibold mb-1">Duration (minutes)</label>
                            <input type="number" name="duration" class="w-full border rounded px-3 py-2" required>
                        </div>
                    </div>
                    <div class="space-y-2 mb-2">
                        <label class="block font-semibold mb-1">Category</label>
                        <select name="category" class="w-full border rounded px-3 py-2" required>
                            <option value="">Select Category</option>
                            <option value="Hair">Hair</option>
                            <option value="Skincare">Skincare</option>
                            <option value="Nails">Nails</option>
                            <option value="Beauty">Beauty</option>
                            <option value="Massage">Massage</option>
                        </select>
                    </div>
                    <div class="flex items-center justify-between p-4 border border-pink-200 rounded-lg mb-2">
                        <div>
                            <label class="text-base font-medium">Service Active</label>
                            <p class="text-sm text-gray-600">Enable or disable this service</p>
                        </div>
                        <input type="checkbox" name="active" value="1" checked class="w-5 h-5 text-pink-500">
                    </div>
                    <div class="flex items-center justify-between p-4 border border-pink-200 rounded-lg mb-2">
                        <div>
                            <label class="text-base font-medium">Home Service Available</label>
                            <p class="text-sm text-gray-600">Offer this service at customer's home</p>
                        </div>
                        <input type="checkbox" name="home_service" value="1" class="w-5 h-5 text-pink-500"
                            id="home_service_checkbox_modal"
                            onchange="document.getElementById('home_price_field_modal').style.display = this.checked ? 'block' : 'none'">
                    </div>
                    <div class="space-y-2 mb-2" id="home_price_field_modal" style="display:none;">
                        <label class="block font-semibold mb-1">Home Service Price (Rp)</label>
                        <input type="number" name="home_price" class="w-full border rounded px-3 py-2"
                            placeholder="Additional price for home service">
                    </div>
                    <div class="space-y-2 mb-2">
                        <label class="block font-semibold mb-1">Image</label>
                        <input type="file" name="image" accept="image/*" class="w-full border rounded px-3 py-2">
                    </div>
                    <div class="flex gap-2 mt-4">
                        <button type="submit"
                            class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-6 py-2 rounded-lg font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition">Save</button>
                        <button type="button" @click="showAddServiceModal = false"
                            class="px-6 py-2 rounded-lg border font-semibold text-pink-500 bg-white shadow">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
        <template x-if="successMsg">
            <div class="fixed top-6 right-6 z-50 bg-green-500 text-white px-6 py-3 rounded shadow-lg" x-text="successMsg">
            </div>
        </template>
        <!-- List services tetap pakai blade, reload manual setelah tambah -->
    </div>
    <script>
        function serviceModal() {
            return {
                showAddServiceModal: false,
                successMsg: '',
                errorMsg: '',
                submitService() {
                    this.errorMsg = '';
                    const form = this.$refs.addServiceForm;
                    const formData = new FormData(form);
                    fetch('/admin/services', {
                            method: 'POST',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content'),
                            },
                            body: formData
                        })
                        .then(async res => {
                            if (res.ok) {
                                this.successMsg = 'Service added successfully!';
                                this.showAddServiceModal = false;
                                setTimeout(() => {
                                    this.successMsg = '';
                                    window.location.reload();
                                }, 1200);
                            } else {
                                const data = await res.json();
                                if (data.errors) {
                                    this.errorMsg = Object.values(data.errors).flat().join('\n');
                                } else if (data.message) {
                                    this.errorMsg = data.message;
                                } else {
                                    this.errorMsg = 'Failed to add service.';
                                }
                            }
                        })
                        .catch(() => {
                            this.errorMsg = 'Failed to add service.';
                        });
                }
            }
        }
    </script>
@endsection
