@extends('layouts.admin')

@section('content')
    <div x-data="galleryCrud()" class="container mx-auto py-8">
        <div class="w-full flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
            <h1 class="text-2xl font-extrabold bg-gradient-to-r from-pink-500 to-purple-500 bg-clip-text text-transparent">
                Gallery Management</h1>
            <div class="flex-shrink-0 flex justify-end w-full sm:w-auto">
                <button @click="openAddModal"
                    class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-500 to-purple-500 text-white px-5 py-2 rounded-xl font-bold shadow hover:from-pink-600 hover:to-purple-700 transition text-base">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 4v16m8-8H4" />
                    </svg>
                    Add Gallery Image
                </button>
            </div>
        </div>
        <template x-if="success">
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4" x-text="success"></div>
        </template>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <template x-for="gallery in galleries" :key="gallery.id">
                <div class="rounded-xl border border-pink-100 shadow p-4 bg-white flex flex-col gap-2">
                    <div class="flex justify-between items-center mb-2">
                        <div class="font-bold text-pink-600 text-lg" x-text="gallery.title"></div>
                        <span class="inline-block bg-pink-100 text-pink-600 px-2 py-0.5 rounded-full text-xs font-semibold"
                            x-text="gallery.category"></span>
                    </div>
                    <div class="flex items-center gap-2 mb-1">
                        <template x-if="gallery.rating">
                            <span
                                class="inline-flex items-center gap-1 bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full text-xs font-semibold">
                                <template x-for="i in Number(gallery.rating)"><svg class="w-3 h-3 inline"
                                        fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.175c.969 0 1.371 1.24.588 1.81l-3.38 2.455a1 1 0 00-.364 1.118l1.287 3.967c.3.921-.755 1.688-1.54 1.118l-3.38-2.455a1 1 0 00-1.175 0l-3.38 2.455c-.784.57-1.838-.197-1.54-1.118l1.287-3.967a1 1 0 00-.364-1.118L2.049 9.394c-.783-.57-.38-1.81.588-1.81h4.175a1 1 0 00.95-.69l1.286-3.967z" />
                                    </svg></template>
                                <span x-text="gallery.rating + '/5'"></span>
                            </span>
                        </template>
                        <template x-if="gallery.client">
                            <span
                                class="inline-flex items-center gap-1 bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-xs font-semibold">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span x-text="gallery.client"></span>
                            </span>
                        </template>
                    </div>
                    <div class="flex gap-2 mb-2">
                        <div class="flex flex-col items-center">
                            <span class="text-xs text-gray-400 mb-1">Before</span>
                            <template x-if="gallery.before_image">
                                <img :src="storageUrl(gallery.before_image)" alt="Before"
                                    class="w-20 h-20 object-cover rounded shadow">
                            </template>
                            <template x-if="!gallery.before_image">
                                <span class="text-gray-300 text-xs">-</span>
                            </template>
                        </div>
                        <div class="flex flex-col items-center">
                            <span class="text-xs text-gray-400 mb-1">After</span>
                            <template x-if="gallery.after_image">
                                <img :src="storageUrl(gallery.after_image)" alt="After"
                                    class="w-20 h-20 object-cover rounded shadow">
                            </template>
                            <template x-if="!gallery.after_image">
                                <span class="text-gray-300 text-xs">-</span>
                            </template>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2 mt-2">
                        <button @click="openEditModal(gallery)"
                            class="inline-flex items-center gap-1 bg-gradient-to-r from-pink-500 to-purple-500 text-white px-4 py-1 rounded-full font-bold shadow hover:from-pink-600 hover:to-purple-700 transition text-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path
                                    d="M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 112.828 2.828L11.828 15.828a2 2 0 01-2.828 0L9 13zm-6 6h6v-2a2 2 0 012-2h2a2 2 0 012 2v2h6" />
                            </svg>
                            Edit
                        </button>
                        <button @click="openDeleteModal(gallery)"
                            class="inline-flex items-center gap-1 bg-red-100 text-red-600 px-4 py-1 rounded-full font-bold shadow hover:bg-red-200 transition text-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path
                                    d="M6 19a2 2 0 002 2h8a2 2 0 002-2V7H6v12zM19 7V5a2 2 0 00-2-2H7a2 2 0 00-2 2v2m5 4v6m4-6v6" />
                            </svg>
                            Delete
                        </button>
                    </div>
                </div>
            </template>
            <div x-show="galleries.length === 0" class="text-center text-gray-400 py-8 col-span-full">No gallery images
                found.</div>
        </div>

        <!-- Add/Edit Modal -->
        <div x-show="showModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 z-50"
            style="display: none;">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">
                <button @click="closeModal"
                    class="absolute top-2 right-2 text-gray-400 hover:text-gray-700">&times;</button>
                <h2 class="text-xl font-bold mb-4"
                    x-text="modalMode === 'add' ? 'Add Gallery Image' : 'Edit Gallery Image'"></h2>
                <form @submit.prevent="submitForm" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Title</label>
                        <input type="text" x-model="form.title" class="w-full border rounded px-3 py-2" required>
                        <template x-if="errors.title">
                            <div class="text-red-500 text-sm" x-text="errors.title"></div>
                        </template>
                    </div>
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Description</label>
                        <textarea x-model="form.description" class="w-full border rounded px-3 py-2"></textarea>
                        <template x-if="errors.description">
                            <div class="text-red-500 text-sm" x-text="errors.description"></div>
                        </template>
                    </div>
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Category</label>
                        <input type="text" x-model="form.category" class="w-full border rounded px-3 py-2">
                        <template x-if="errors.category">
                            <div class="text-red-500 text-sm" x-text="errors.category"></div>
                        </template>
                    </div>
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Client</label>
                        <input type="text" x-model="form.client" class="w-full border rounded px-3 py-2"
                            placeholder="Client name (optional)">
                        <template x-if="errors.client">
                            <div class="text-red-500 text-sm" x-text="errors.client"></div>
                        </template>
                    </div>
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Before Image <span class="text-red-500">*</span></label>
                        <input type="file" accept="image/*" @change="handleFile($event, 'before_image')"
                            class="w-full border rounded px-3 py-2" x-bind:required="modalMode === 'add'">
                        <template x-if="form.before_image_url">
                            <img :src="form.before_image_url" alt="Before" class="w-20 h-20 object-cover mt-2 rounded">
                        </template>
                        <template x-if="errors.before_image">
                            <div class="text-red-500 text-sm" x-text="errors.before_image"></div>
                        </template>
                    </div>
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">After Image</label>
                        <input type="file" accept="image/*" @change="handleFile($event, 'after_image')"
                            class="w-full border rounded px-3 py-2">
                        <template x-if="form.after_image_url">
                            <img :src="form.after_image_url" alt="After" class="w-20 h-20 object-cover mt-2 rounded">
                        </template>
                        <template x-if="errors.after_image">
                            <div class="text-red-500 text-sm" x-text="errors.after_image"></div>
                        </template>
                    </div>
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Rating</label>
                        <input type="number" x-model="form.rating" min="1" max="5"
                            class="w-full border rounded px-3 py-2">
                        <template x-if="errors.rating">
                            <div class="text-red-500 text-sm" x-text="errors.rating"></div>
                        </template>
                    </div>
                    <div class="flex justify-between">
                        <button type="button" @click="closeModal"
                            class="inline-flex items-center gap-2 text-gray-600 bg-gray-100 px-4 py-2 rounded-xl font-semibold shadow hover:bg-gray-200 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Cancel
                        </button>
                        <button type="submit"
                            class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-500 to-purple-500 text-white px-5 py-2 rounded-xl font-bold shadow hover:from-pink-600 hover:to-purple-700 transition"
                            x-text="modalMode && modalMode === 'add' ? 'Save' : 'Update'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M5 13l4 4L19 7" />
                            </svg>
                            <span x-text="modalMode && modalMode === 'add' ? 'Save' : 'Update'"></span>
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
                <h2 class="text-xl font-bold mb-4">Delete Gallery Image</h2>
                <p>Are you sure you want to delete <span class="font-semibold" x-text="deleteTarget?.title"></span>?</p>
                <div class="flex justify-end mt-6">
                    <button @click="closeDeleteModal"
                        class="inline-flex items-center gap-2 text-gray-600 bg-gray-100 px-4 py-2 rounded-xl font-semibold shadow hover:bg-gray-200 transition mr-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Cancel
                    </button>
                    <button @click="deleteGallery"
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-red-500 to-pink-500 text-white px-5 py-2 rounded-xl font-bold shadow hover:from-red-600 hover:to-pink-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path
                                d="M6 19a2 2 0 002 2h8a2 2 0 002-2V7H6v12zM19 7V5a2 2 0 00-2-2H7a2 2 0 00-2 2v2m5 4v6m4-6v6" />
                        </svg>
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer
        onerror="var s=document.createElement('script');s.src='/js/alpinejs.min.js';s.defer=true;document.body.appendChild(s);">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                if (typeof window.Alpine === 'undefined') {
                    alert('Alpine.js gagal dimuat. Pastikan koneksi internet atau gunakan fallback lokal.');
                }
            }, 1000);
        });

        function galleryCrud() {
            return {
                galleries: @json($galleries),
                showModal: false,
                showDeleteModal: false,
                modalMode: 'add',
                form: {
                    id: null,
                    title: '',
                    description: '',
                    category: '',
                    client: '',
                    before_image: null,
                    after_image: null,
                    rating: '',
                    before_image_url: '',
                    after_image_url: ''
                },
                errors: {},
                success: '',
                deleteTarget: null,
                openAddModal() {
                    this.resetForm();
                    this.modalMode = 'add';
                    this.showModal = true;
                },
                openEditModal(gallery) {
                    this.resetForm();
                    this.modalMode = 'edit';
                    this.form.id = gallery.id;
                    this.form.title = gallery.title;
                    this.form.description = gallery.description;
                    this.form.category = gallery.category;
                    this.form.client = gallery.client || '';
                    this.form.rating = gallery.rating;
                    this.form.before_image_url = gallery.before_image ? this.storageUrl(gallery.before_image) : '';
                    this.form.after_image_url = gallery.after_image ? this.storageUrl(gallery.after_image) : '';
                    this.showModal = true;
                },
                openDeleteModal(gallery) {
                    this.deleteTarget = gallery;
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
                        title: '',
                        description: '',
                        category: '',
                        client: '',
                        before_image: null,
                        after_image: null,
                        rating: '',
                        before_image_url: '',
                        after_image_url: ''
                    };
                    this.errors = {};
                },
                handleFile(e, field) {
                    const file = e.target.files[0];
                    if (file) {
                        // Validate file size (max 2MB)
                        if (file.size > 2048 * 1024) {
                            Swal.fire({
                                icon: 'error',
                                title: 'File too large',
                                text: 'Please select an image smaller than 2MB.'
                            });
                            e.target.value = '';
                            return;
                        }

                        // Validate file type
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

                        this.form[field] = file;
                        this.form[field + '_url'] = URL.createObjectURL(file);
                    }
                },
                storageUrl(filename) {
                    return '/storage/gallery/' + filename;
                },
                async submitForm() {
                    this.errors = {};

                    // Frontend validation
                    if (!this.form.title.trim()) {
                        this.errors.title = ['Title is required.'];
                        return;
                    }

                    if (this.modalMode === 'add' && !this.form.before_image) {
                        this.errors.before_image = ['Before image is required.'];
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: 'Before image is required when adding a new gallery item.'
                        });
                        return;
                    }

                    let url = '';
                    let method = '';
                    let isEdit = this.modalMode === 'edit';

                    if (isEdit) {
                        url = `/admin/gallery-management/${this.form.id}`;
                        method = 'POST';
                    } else {
                        url = `/admin/gallery-management`;
                        method = 'POST';
                    }

                    const formData = new FormData();
                    formData.append('title', this.form.title);
                    formData.append('description', this.form.description);
                    formData.append('category', this.form.category);
                    formData.append('client', this.form.client);
                    formData.append('rating', this.form.rating);

                    if (this.form.before_image instanceof File) {
                        formData.append('before_image', this.form.before_image);
                    }
                    if (this.form.after_image instanceof File) {
                        formData.append('after_image', this.form.after_image);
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
                            this.success = isEdit ? 'Gallery image updated!' : 'Gallery image added!';
                            this.closeModal();
                            await this.fetchGalleries(); // Refresh data
                            Swal.fire({
                                icon: 'success',
                                title: this.success,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                // Auto refresh page to ensure UI is updated
                                window.location.reload();
                            });
                        } else if (data.errors) {
                            this.errors = data.errors;
                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                text: Object.values(data.errors).flat().join('\n')
                            });
                        } else if (res.status === 419) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Session expired',
                                text: 'Please refresh the page.'
                            });
                        } else if (res.status === 403) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Forbidden',
                                text: 'You do not have permission.'
                            });
                        } else {
                            this.errors = {
                                general: 'An error occurred.'
                            };
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'An error occurred.'
                            });
                        }
                    } catch (e) {
                        console.error('Submit error:', e);
                        this.errors = {
                            general: 'Network error occurred.'
                        };
                        Swal.fire({
                            icon: 'error',
                            title: 'Network Error',
                            text: 'Please check your connection and try again.'
                        });
                    }
                },
                async deleteGallery() {
                    if (!this.deleteTarget) return;

                    try {
                        const formData = new URLSearchParams();
                        formData.append('_method', 'DELETE');
                        formData.append('_token', '{{ csrf_token() }}');

                        const res = await fetch(`/admin/gallery-management/${this.deleteTarget.id}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: formData
                        });

                        let data;
                        try {
                            data = await res.json();
                        } catch (e) {
                            data = {};
                        }

                        if (res.ok && data.success) {
                            this.success = 'Gallery image deleted!';
                            this.closeDeleteModal();
                            await this.fetchGalleries(); // Refresh data
                            Swal.fire({
                                icon: 'success',
                                title: this.success,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                // Auto refresh page to ensure UI is updated
                                window.location.reload();
                            });
                        } else if (res.status === 419) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Session expired',
                                text: 'Please refresh the page.'
                            });
                        } else if (res.status === 403) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Forbidden',
                                text: 'You do not have permission.'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Delete failed!',
                                text: data.message || 'An error occurred while deleting.'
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
                },
                async fetchGalleries() {
                    try {
                        const res = await fetch('/admin/gallery-management?ajax=1');
                        if (res.ok) {
                            this.galleries = await res.json();
                        }
                    } catch (e) {
                        console.error('Error fetching galleries:', e);
                    }
                }
            }
        }
    </script>
@endsection
