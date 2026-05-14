@extends('layouts.admin')

@php
    use Illuminate\Support\Facades\Storage;
@endphp
@section('admin_back')
    <a href="{{ route('dashboard.admin') }}"
        class="border border-gray-300 rounded-lg px-5 py-2 flex items-center gap-2 text-gray-700 hover:bg-gray-100">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M15 19l-7-7 7-7" />
        </svg>
        Back to Admin
    </a>
@endsection
@section('content')
    <div class="max-w-2xl mx-auto py-8">
        @if ($errors->any())
            <div class="mb-4 text-red-600">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <h1 class="text-2xl font-bold mb-6 bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">Edit
            Service</h1>
        <form id="editServiceForm" action="{{ url('/admin/services/' . $service->id) }}" method="POST"
            enctype="multipart/form-data" class="bg-white rounded-xl shadow p-6 space-y-6">
            @csrf
            @method('PUT')
            <div class="space-y-2">
                <label class="block font-semibold mb-1">Service Name</label>
                <input type="text" name="name" class="w-full border rounded px-3 py-2"
                    value="{{ old('name', $service->name) }}" required>
            </div>
            <div class="space-y-2">
                <label class="block font-semibold mb-1">Description</label>
                <textarea name="description" class="w-full border rounded px-3 py-2" rows="3" required>{{ old('description', $service->description) }}</textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="block font-semibold mb-1">Salon Price (Rp)</label>
                    <input type="number" name="price" class="w-full border rounded px-3 py-2"
                        value="{{ old('price', $service->price) }}" required>
                </div>
                <div class="space-y-2">
                    <label class="block font-semibold mb-1">Duration (minutes)</label>
                    <input type="number" name="duration" class="w-full border rounded px-3 py-2"
                        value="{{ old('duration', $service->duration) }}" required>
                </div>
            </div>
            <div class="space-y-2">
                <label class="block font-semibold mb-1">Category</label>
                <select name="category" class="w-full border rounded px-3 py-2" required>
                    <option value="">Select Category</option>
                    <option value="Hair" @if (old('category', $service->category) === 'Hair') selected @endif>Hair</option>
                    <option value="Skincare" @if (old('category', $service->category) === 'Skincare') selected @endif>Skincare</option>
                    <option value="Nails" @if (old('category', $service->category) === 'Nails') selected @endif>Nails</option>
                    <option value="Beauty" @if (old('category', $service->category) === 'Beauty') selected @endif>Beauty</option>
                    <option value="Massage" @if (old('category', $service->category) === 'Massage') selected @endif>Massage</option>
                </select>
            </div>
            <div class="flex items-center justify-between p-4 border border-pink-200 rounded-lg">
                <div>
                    <label class="text-base font-medium">Service Active</label>
                    <p class="text-sm text-gray-600">Enable or disable this service</p>
                </div>
                <input type="checkbox" name="active" value="1" class="w-5 h-5 text-pink-500"
                    @if (old('active', $service->active)) checked @endif>
            </div>
            <div class="flex items-center justify-between p-4 border border-pink-200 rounded-lg">
                <div>
                    <label class="text-base font-medium">Home Service Available</label>
                    <p class="text-sm text-gray-600">Offer this service at customer's home</p>
                </div>
                <input type="checkbox" name="home_service" value="1" class="w-5 h-5 text-pink-500"
                    id="home_service_checkbox" @if (old('home_service', $service->home_service)) checked @endif
                    onchange="document.getElementById('home_price_field').style.display = this.checked ? 'block' : 'none'">
            </div>
            <div class="space-y-2" id="home_price_field"
                style="display:{{ old('home_service', $service->home_service) ? 'block' : 'none' }};">
                <label class="block font-semibold mb-1">Home Service Price (Rp)</label>
                <input type="number" name="home_price" class="w-full border rounded px-3 py-2"
                    value="{{ old('home_price', $service->home_price) }}" placeholder="Additional price for home service">
            </div>
            <div class="space-y-2">
                <label class="block font-semibold mb-1">Image</label>
                <input type="file" name="image" accept="image/*" class="w-full border rounded px-3 py-2">
                @if ($service->image)
                    <img src="{{ asset('storage/' . (str_contains($service->image, '/') ? $service->image : 'services/' . $service->image)) }}" alt="Service Image"
                        class="w-32 h-32 object-cover mt-2 rounded-lg border">
                @endif
            </div>
            <div class="flex gap-2 mt-4">
                <button type="submit"
                    class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-6 py-2 rounded-lg font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition">Update</button>
                <button type="button" class="px-6 py-2 rounded-lg border font-semibold text-red-500 bg-white shadow"
                    onclick="deleteService(event)">Delete</button>
                <a href="{{ route('dashboard.admin') }}"
                    class="px-6 py-2 rounded-lg border font-semibold text-pink-500 bg-white shadow">Cancel</a>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('editServiceForm').onsubmit = function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Update Service?',
                text: 'Are you sure you want to update this service?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Yes, update',
            }).then((result) => {
                if (result.isConfirmed) {
                    e.target.submit();
                }
            });
        };

        function deleteService(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Delete Service?',
                text: 'This action cannot be undone!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Yes, delete',
            }).then((result) => {
                if (result.isConfirmed) {
                    let form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '{{ url(' / admin / services / ' . $service->id) }}';
                    form.innerHTML = `@csrf @method('DELETE')`;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    </script>
@endsection
