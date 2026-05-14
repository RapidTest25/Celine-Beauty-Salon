@extends('layouts.admin')

@section('content')
    <div x-data="stylistCrud()" class="container mx-auto py-8">
        <div class="w-full flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
            <h1 class="text-2xl font-extrabold bg-gradient-to-r from-pink-500 to-purple-500 bg-clip-text text-transparent">
                Stylist Management</h1>
            <div class="flex-shrink-0 flex justify-end w-full sm:w-auto">
                <button @click="openAddModal"
                    class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-500 to-purple-500 text-white px-5 py-2 rounded-xl font-bold shadow hover:from-pink-600 hover:to-purple-700 transition text-base">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 4v16m8-8H4" />
                    </svg>
                    Add Stylist
                </button>
            </div>
        </div>

        <template x-if="success">
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4" x-text="success"></div>
        </template>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="stylist in stylists" :key="stylist.id">
                <div class="bg-white rounded-xl border border-pink-100 shadow-lg p-6 flex flex-col">
                    <div class="flex items-center mb-4">
                        <template x-if="stylist.image">
                            <img :src="'/storage/stylists/' + stylist.image" alt="Stylist Photo"
                                class="w-16 h-16 rounded-full object-cover mr-4">
                        </template>
                        <template x-if="!stylist.image">
                            <div
                                class="w-16 h-16 rounded-full bg-gradient-to-r from-pink-200 to-purple-200 flex items-center justify-center mr-4">
                                <svg class="w-8 h-8 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        </template>
                        <div class="flex-1">
                            <h3 class="font-bold text-lg text-pink-600" x-text="stylist.name"></h3>
                            <p class="text-sm text-gray-600" x-text="stylist.specialty"></p>
                        </div>
                    </div>

                    <div class="space-y-2 mb-4 flex-1">
                        <div class="flex items-center text-sm text-gray-600">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 7.89a2 2 0 002.83 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span x-text="stylist.email"></span>
                        </div>
                        <template x-if="stylist.phone">
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <span x-text="stylist.phone"></span>
                            </div>
                        </template>
                        <div class="flex items-center text-sm text-gray-600">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span x-text="stylist.experience_years + ' years experience'"></span>
                        </div>
                        <template x-if="stylist.rating > 0">
                            <div class="flex items-center text-sm">
                                <template x-for="i in 5" :key="i">
                                    <svg :class="i <= stylist.rating ? 'text-yellow-400' : 'text-gray-300'" class="w-4 h-4"
                                        fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.175c.969 0 1.371 1.24.588 1.81l-3.38 2.455a1 1 0 00-.364 1.118l1.287 3.967c.3.921-.755 1.688-1.54 1.118l-3.38-2.455a1 1 0 00-1.175 0l-3.38 2.455c-.784.57-1.838-.197-1.54-1.118l1.287-3.967a1 1 0 00-.364-1.118L2.049 9.394c-.783-.57-.38-1.81.588-1.81h4.175a1 1 0 00.95-.69l1.286-3.967z" />
                                    </svg>
                                </template>
                                <span class="ml-1 text-gray-600" x-text="'(' + stylist.rating + '/5)'"></span>
                            </div>
                        </template>
                    </div>

                    <div class="flex gap-2 mt-4">
                        <button @click="openEditModal(stylist)"
                            class="flex-1 bg-gradient-to-r from-pink-500 to-purple-500 text-white px-3 py-2 rounded-lg font-semibold hover:from-pink-600 hover:to-purple-700 transition text-sm">
                            Edit
                        </button>
                        <button @click="openDeleteModal(stylist)"
                            class="flex-1 bg-red-100 text-red-600 px-3 py-2 rounded-lg font-semibold hover:bg-red-200 transition text-sm">
                            Delete
                        </button>
                    </div>
                </div>
            </template>

            <div x-show="stylists.length === 0" class="text-center text-gray-400 py-8 col-span-full">
                No stylists found.
            </div>
        </div>

        <!-- Add/Edit Modal -->
        <div x-show="showModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 z-50"
            style="display: none;">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-2xl p-6 relative max-h-[90vh] overflow-y-auto">
                <button @click="closeModal"
                    class="absolute top-2 right-2 text-gray-400 hover:text-gray-700">&times;</button>
                <h2 class="text-xl font-bold mb-4" x-text="modalMode === 'add' ? 'Add Stylist' : 'Edit Stylist'"></h2>
                <form @submit.prevent="submitForm" enctype="multipart/form-data">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block font-semibold mb-1">Name *</label>
                            <input type="text" x-model="form.name" class="w-full border rounded px-3 py-2" required>
                            <template x-if="errors.name">
                                <div class="text-red-500 text-sm" x-text="errors.name"></div>
                            </template>
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">Email *</label>
                            <input type="email" x-model="form.email" class="w-full border rounded px-3 py-2" required>
                            <template x-if="errors.email">
                                <div class="text-red-500 text-sm" x-text="errors.email"></div>
                            </template>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block font-semibold mb-1">Phone</label>
                            <input type="text" x-model="form.phone" class="w-full border rounded px-3 py-2">
                            <template x-if="errors.phone">
                                <div class="text-red-500 text-sm" x-text="errors.phone"></div>
                            </template>
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">Specialty *</label>
                            <select x-model="form.specialty" class="w-full border rounded px-3 py-2" required>
                                <option value="">Select Specialty</option>
                                <option value="Hair Specialist">Hair Specialist</option>
                                <option value="Skincare Expert">Skincare Expert</option>
                                <option value="Nail Artist">Nail Artist</option>
                                <option value="Beauty Consultant">Beauty Consultant</option>
                                <option value="Makeup Artist">Makeup Artist</option>
                            </select>
                            <template x-if="errors.specialty">
                                <div class="text-red-500 text-sm" x-text="errors.specialty"></div>
                            </template>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Experience Years *</label>
                        <input type="number" x-model="form.experience_years" min="0"
                            class="w-full border rounded px-3 py-2" required>
                        <template x-if="errors.experience_years">
                            <div class="text-red-500 text-sm" x-text="errors.experience_years"></div>
                        </template>
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Bio</label>
                        <textarea x-model="form.bio" class="w-full border rounded px-3 py-2" rows="3"></textarea>
                        <template x-if="errors.bio">
                            <div class="text-red-500 text-sm" x-text="errors.bio"></div>
                        </template>
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Photo</label>
                        <input type="file" accept="image/*" @change="handleFile($event)"
                            class="w-full border rounded px-3 py-2">
                        <template x-if="form.image_url">
                            <img :src="form.image_url" alt="Preview" class="w-20 h-20 object-cover mt-2 rounded">
                        </template>
                        <template x-if="errors.image">
                            <div class="text-red-500 text-sm" x-text="errors.image"></div>
                        </template>
                    </div>

                    <div class="flex justify-between">
                        <button type="button" @click="closeModal"
                            class="inline-flex items-center gap-2 text-gray-600 bg-gray-100 px-4 py-2 rounded-xl font-semibold shadow hover:bg-gray-200 transition">
                            Cancel
                        </button>
                        <button type="submit"
                            class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-500 to-purple-500 text-white px-5 py-2 rounded-xl font-bold shadow hover:from-pink-600 hover:to-purple-700 transition">
                            <span x-text="modalMode === 'add' ? 'Save' : 'Update'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Delete Modal -->
        <div x-show="showDeleteModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 z-50"
            style="display: none;">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
                <button @click="closeDeleteModal"
                    class="absolute top-2 right-2 text-gray-400 hover:text-gray-700">&times;</button>
                <h2 class="text-xl font-bold mb-4">Delete Stylist</h2>
                <p>Are you sure you want to delete <span class="font-semibold" x-text="deleteTarget?.name"></span>?</p>
                <div class="flex justify-end mt-6">
                    <button @click="closeDeleteModal"
                        class="inline-flex items-center gap-2 text-gray-600 bg-gray-100 px-4 py-2 rounded-xl font-semibold shadow hover:bg-gray-200 transition mr-4">
                        Cancel
                    </button>
                    <button @click="deleteStylist"
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-red-500 to-pink-500 text-white px-5 py-2 rounded-xl font-bold shadow hover:from-red-600 hover:to-pink-600 transition">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function stylistCrud() {
            return {
                stylists: @json($stylists),
                showModal: false,
                showDeleteModal: false,
                modalMode: 'add',
                form: {
                    id: null,
                    name: '',
                    email: '',
                    phone: '',
                    specialty: '',
                    bio: '',
                    experience_years: 0,
                    image: null,
                    image_url: ''
                },
                errors: {},
                success: '',
                deleteTarget: null,

                openAddModal() {
                    this.resetForm();
                    this.modalMode = 'add';
                    this.showModal = true;
                },

                openEditModal(stylist) {
                    this.resetForm();
                    this.modalMode = 'edit';
                    this.form.id = stylist.id;
                    this.form.name = stylist.name;
                    this.form.email = stylist.email;
                    this.form.phone = stylist.phone || '';
                    this.form.specialty = stylist.specialty;
                    this.form.bio = stylist.bio || '';
                    this.form.experience_years = stylist.experience_years;
                    this.form.image_url = stylist.image ? '/storage/stylists/' + stylist.image : '';
                    this.showModal = true;
                },

                openDeleteModal(stylist) {
                    this.deleteTarget = stylist;
                    this.showDeleteModal = true;
                },

                closeModal() {
                    this.showModal = false;
                    this.errors = {};
                },

                closeDeleteModal() {
                    this.showDeleteModal = false;
                },

                resetForm() {
                    this.form = {
                        id: null,
                        name: '',
                        email: '',
                        phone: '',
                        specialty: '',
                        bio: '',
                        experience_years: 0,
                        image: null,
                        image_url: ''
                    };
                    this.errors = {};
                },

                handleFile(e) {
                    const file = e.target.files[0];
                    if (file) {
                        if (file.size > 2048 * 1024) {
                            Swal.fire({
                                icon: 'error',
                                title: 'File too large',
                                text: 'Please select an image smaller than 2MB.'
                            });
                            e.target.value = '';
                            return;
                        }

                        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                        if (!allowedTypes.includes(file.type)) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Invalid file type',
                                text: 'Please select a valid image file (JPEG, PNG, JPG, or GIF).'
                            });
                            e.target.value = '';
                            return;
                        }

                        this.form.image = file;
                        this.form.image_url = URL.createObjectURL(file);
                    }
                },

                async submitForm() {
                    this.errors = {};

                    if (!this.form.name.trim()) {
                        this.errors.name = ['Name is required.'];
                        return;
                    }

                    if (!this.form.email.trim()) {
                        this.errors.email = ['Email is required.'];
                        return;
                    }

                    let url = '';
                    let method = '';
                    let isEdit = this.modalMode === 'edit';

                    if (isEdit) {
                        url = `/admin/stylist-management/${this.form.id}`;
                        method = 'POST';
                    } else {
                        url = `/admin/stylist-management`;
                        method = 'POST';
                    }

                    const formData = new FormData();
                    formData.append('name', this.form.name);
                    formData.append('email', this.form.email);
                    formData.append('phone', this.form.phone);
                    formData.append('specialty', this.form.specialty);
                    formData.append('bio', this.form.bio);
                    formData.append('experience_years', this.form.experience_years);

                    if (this.form.image instanceof File) {
                        formData.append('image', this.form.image);
                    }

                    formData.append('_token', '{{ csrf_token() }}');
                    if (isEdit) {
                        formData.append('_method', 'PATCH');
                    }

                    try {
                        const res = await fetch(url, {
                            method: method,
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        let data;
                        try {
                            data = await res.json();
                        } catch (e) {
                            data = {};
                        }

                        if (res.ok && data.success) {
                            this.success = isEdit ? 'Stylist updated!' : 'Stylist added!';
                            this.closeModal();
                            Swal.fire({
                                icon: 'success',
                                title: this.success,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.reload();
                            });
                        } else if (data.errors) {
                            this.errors = data.errors;
                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                text: Object.values(data.errors).flat().join('\n')
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'An error occurred.'
                            });
                        }
                    } catch (e) {
                        console.error('Submit error:', e);
                        Swal.fire({
                            icon: 'error',
                            title: 'Network Error',
                            text: 'Please check your connection and try again.'
                        });
                    }
                },

                async deleteStylist() {
                    if (!this.deleteTarget) return;

                    try {
                        const formData = new URLSearchParams();
                        formData.append('_token', '{{ csrf_token() }}');
                        formData.append('_method', 'DELETE');

                        const res = await fetch(`/admin/stylist-management/${this.deleteTarget.id}`, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        let data;
                        try {
                            data = await res.json();
                        } catch (e) {
                            data = {};
                        }

                        if (res.ok && data.success) {
                            this.closeDeleteModal();
                            Swal.fire({
                                icon: 'success',
                                title: 'Stylist deleted!',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to delete stylist.'
                            });
                        }
                    } catch (e) {
                        console.error('Delete error:', e);
                        Swal.fire({
                            icon: 'error',
                            title: 'Network Error',
                            text: 'Please check your connection and try again.'
                        });
                    }
                }
            }
        }
    </script>
@endsection
