@extends('layouts.admin')
@section('admin_back')
{{-- tombol back dihilangkan --}}
@endsection
@section('content')
<div x-data="userModal()" x-init="window.userModalRef = $data">
    <div class="w-full flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <h1 class="text-2xl font-extrabold bg-gradient-to-r from-pink-500 to-purple-500 bg-clip-text text-transparent">Manage Users</h1>
        <div class="flex-shrink-0 flex justify-end w-full sm:w-auto">
            <button @click="showAdd = true" class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-500 to-purple-500 text-white px-5 py-2 rounded-xl font-bold shadow hover:from-pink-600 hover:to-purple-700 transition text-base">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 4v16m8-8H4" />
                </svg>
                Add User
            </button>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($users as $user)
            <div class="rounded-xl border border-pink-100 shadow p-4 bg-white flex flex-col gap-2">
                <div class="flex justify-between items-center">
                    <div class="font-bold text-pink-600">{{ $user->name }}</div>
                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold @if($user->role=='admin') bg-purple-100 text-purple-700 @else bg-pink-100 text-pink-600 @endif">{{ ucfirst($user->role) }}</span>
                </div>
                <div class="text-xs text-gray-500 mb-1">User ID: {{ $user->id }}</div>
                <div class="flex items-center gap-2 text-xs"><svg class="w-4 h-4 text-pink-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M16 12v1a4 4 0 01-8 0v-1" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>{{ $user->email }}</div>
                <div class="flex flex-wrap gap-2 mt-2">
                    <button @click="openEdit({ id: {{ $user->id }}, name: '{{ $user->name }}', email: '{{ $user->email }}', role: '{{ strtolower($user->role) }}' })" class="inline-flex items-center gap-1 bg-gradient-to-r from-pink-500 to-purple-500 text-white px-4 py-1 rounded-full font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition text-xs"><svg class='w-4 h-4' fill='none' stroke='currentColor' stroke-width='2' viewBox='0 0 24 24'>
                            <path d='M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 112.828 2.828L11.828 15.828a2 2 0 01-2.828 0L9 13zm-6 6h6v-2a2 2 0 012-2h2a2 2 0 012 2v2h6' />
                        </svg>Edit</button>
                    <form action="/admin/users/{{ $user->id }}" method="POST" class="delete-user-form">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="inline-flex items-center gap-1 bg-red-100 text-red-600 px-4 py-1 rounded-full font-semibold shadow hover:bg-red-200 transition text-xs delete-user-btn"><svg class='w-4 h-4' fill='none' stroke='currentColor' stroke-width='2' viewBox='0 0 24 24'>
                                <path d='M6 19a2 2 0 002 2h8a2 2 0 002-2V7H6v12zM19 7V5a2 2 0 00-2-2H7a2 2 0 00-2 2v2m5 4v6m4-6v6' />
                            </svg>Delete</button>
                    </form>
                </div>
            </div>
            @empty
            <div class="text-center text-gray-400 py-8">No users found.</div>
            @endforelse
        </div>
    </div>
    <!-- Add User Modal -->
    <div x-show="showAdd" class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-40" style="display: none;">
        <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-md relative">
            <button @click="showAdd = false" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600">&times;</button>
            <h2 class="text-xl font-bold mb-4">Add User</h2>
            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block font-semibold mb-1">Name</label>
                    <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Email</label>
                    <input type="email" name="email" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Password</label>
                    <input type="password" name="password" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Role</label>
                    <select name="role" class="w-full border rounded px-3 py-2" required>
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="flex gap-2 mt-4">
                    <button type="submit" class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-6 py-2 rounded-lg font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition">Save</button>
                    <button type="button" @click="showAdd = false" class="px-6 py-2 rounded-lg border font-semibold text-pink-500 bg-white shadow">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Edit User Modal -->
    <div x-show="showEdit" class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-40" style="display: none;">
        <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-md relative">
            <button @click="showEdit = false" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600">&times;</button>
            <h2 class="text-xl font-bold mb-4">Edit User</h2>
            <form id="editUserForm" action="" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-semibold mb-1">Name</label>
                    <input type="text" name="name" x-model="editUser.name" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Email</label>
                    <input type="email" name="email" x-model="editUser.email" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Role</label>
                    <select name="role" x-model="editUser.role" class="w-full border rounded px-3 py-2" required>
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="flex gap-2 mt-4">
                    <button type="submit" class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-6 py-2 rounded-lg font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition">Update</button>
                    <button type="button" @click="showEdit = false" class="px-6 py-2 rounded-lg border font-semibold text-pink-500 bg-white shadow">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Alpine.js for modal -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('alpine:init', () => {
        try {
            Alpine.data('userModal', () => ({
                showEdit: false,
                showAdd: false,
                editUser: null,
                openEdit(user) {
                    this.editUser = user;
                    this.showEdit = true;
                    setTimeout(() => {
                        document.getElementById('editUserForm').action = '/admin/users/' + user.id;
                    }, 10);
                }
            }));
        } catch (e) {
            console.error('Alpine init error:', e);
        }
    });
    document.addEventListener('DOMContentLoaded', function() {
        // Fallback: buka modal Add User jika Alpine gagal
        var addUserBtn = document.querySelector('button.bg-gradient-to-r');
        var addUserModal = document.querySelector('div[x-show="showAdd"]');
        if (addUserBtn && addUserModal) {
            addUserBtn.addEventListener('click', function() {
                if (!window.Alpine || !window.userModalRef) {
                    addUserModal.style.display = 'flex';
                }
            });
        }
        window.setEditUserAction = function(id) {
            document.getElementById('editUserForm').action = '/admin/users/' + id;
        }
        // SweetAlert for delete confirmation
        document.querySelectorAll('.delete-user-btn').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');
                Swal.fire({
                    title: 'Delete User?',
                    text: 'This action cannot be undone!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete',
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: '{{ session('
        success ') }}',
        timer: 2000,
        showConfirmButton: false
    });
</script>
@endif
@if($errors->any() && old('password'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        window.setTimeout(function() {
            if (window.userModalRef) {
                window.userModalRef.showAdd = true;
            }
        }, 100);
    });
</script>
@endif
@if($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        html: `{!! implode('<br>', $errors->all()) !!}`,
    });
</script>
@endif
@endsection