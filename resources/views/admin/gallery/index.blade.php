@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">Manage Gallery</h1>
    <a href="{{ route('admin.gallery.create') }}" class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-4 py-2 rounded-lg font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition">+ Add Image</a>
</div>
<div class="bg-white rounded-xl shadow p-6">
    <table class="min-w-full divide-y divide-gray-200">
        <thead>
            <tr>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                <th class="px-4 py-2"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($galleries as $gallery)
            <tr>
                <td class="px-4 py-2">
                    <img src="{{ asset('storage/galleries/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-20 h-20 object-cover rounded-lg border" />
                </td>
                <td class="px-4 py-2 font-semibold">{{ $gallery->title }}</td>
                <td class="px-4 py-2">{{ $gallery->category }}</td>
                <td class="px-4 py-2">{{ $gallery->description }}</td>
                <td class="px-4 py-2 flex gap-2">
                    <a href="{{ route('admin.gallery.edit', $gallery->id) }}" class="flex items-center gap-1 px-3 py-1 bg-purple-100 text-purple-700 rounded-lg shadow hover:bg-purple-200 transition font-semibold">Edit</a>
                    <form action="{{ route('admin.gallery.destroy', $gallery->id) }}" method="POST" onsubmit="return confirm('Delete this image?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="flex items-center gap-1 px-3 py-1 bg-red-100 text-red-600 rounded-lg shadow hover:bg-red-200 transition font-semibold">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-gray-400 py-8">No gallery images found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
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
@endsection