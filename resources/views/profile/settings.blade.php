@extends('layouts.app')
@section('content')
    <div class="min-h-screen bg-gradient-to-br from-rose-50 via-pink-50 to-purple-50">
        <!-- Header -->
        <header class="bg-white/95 backdrop-blur-sm shadow-sm border-b sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center space-x-3">
                        <img src="{{ asset('assets/images/logo-celine.png') }}" alt="Celine Beauty Logo"
                            class="h-10 w-auto rounded-lg shadow-sm">
                        <div>
                            <h1
                                class="text-xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                                Account Settings</h1>
                            <p class="text-xs text-gray-500">Manage your profile and preferences</p>
                        </div>
                    </div>
                    <a href="/dashboard"
                        class="border-pink-200 text-pink-600 hover:bg-pink-50 bg-transparent border px-4 py-2 rounded-lg font-semibold flex items-center gap-2">
                        <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M15 19l-7-7 7-7" />
                        </svg>
                        Back to Dashboard
                    </a>
                </div>
            </div>
        </header>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="profileSettings()">
            <!-- Tabs -->
            <div class="flex gap-2 mb-6">
                <button :class="tab === 'profile' ? 'bg-pink-500 text-white' : 'bg-white text-pink-500'"
                    class="px-4 py-2 rounded border font-semibold shadow" @click="tab='profile'">
                    <svg class="h-4 w-4 mr-2 inline" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <circle cx="12" cy="7" r="4" />
                        <path d="M5.5 21a7.5 7.5 0 0113 0" />
                    </svg>
                    Profile
                </button>
                <button :class="tab === 'security' ? 'bg-pink-500 text-white' : 'bg-white text-pink-500'"
                    class="px-4 py-2 rounded border font-semibold shadow" @click="tab='security'">
                    <svg class="h-4 w-4 mr-2 inline" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <rect x="3" y="11" width="18" height="11" rx="2" />
                        <path d="M7 11V7a5 5 0 0110 0v4" />
                    </svg>
                    Security
                </button>
                <button :class="tab === 'notifications' ? 'bg-pink-500 text-white' : 'bg-white text-pink-500'"
                    class="px-4 py-2 rounded border font-semibold shadow" @click="tab='notifications'">
                    <svg class="h-4 w-4 mr-2 inline" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path d="M18 8a6 6 0 10-12 0c0 7-3 9-3 9h18s-3-2-3-9" />
                        <path d="M13.73 21a2 2 0 01-3.46 0" />
                    </svg>
                    Notifications
                </button>
            </div>

            <!-- Profile Tab -->
            <div x-show="tab==='profile'" class="transition">
                <div class="bg-white rounded-xl shadow-lg border-pink-100 p-8">
                    <h2 class="text-2xl font-bold mb-2">Profile Information</h2>
                    <p class="text-gray-500 mb-6">Update your personal information and contact details</p>
                    <form method="POST" action="{{ route('profile.update') }}"
                        class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="block font-semibold mb-1">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                                class="w-full border-pink-200 rounded-lg focus:border-pink-500" required>
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                                class="w-full border-pink-200 rounded-lg focus:border-pink-500" required>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-semibold mb-1">Phone Number</label>
                            <input type="tel" name="phone" value="{{ old('phone', Auth::user()->phone) }}"
                                class="w-full border-pink-200 rounded-lg focus:border-pink-500" required>
                        </div>
                        <div class="md:col-span-2">
                            <button type="submit"
                                class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-semibold px-6 py-2 rounded-lg">
                                Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Security Tab -->
            <div x-show="tab==='security'" class="transition">
                <div class="bg-white rounded-xl shadow-lg border-pink-100 p-8">
                    <h2 class="text-2xl font-bold mb-2">Change Password</h2>
                    <p class="text-gray-500 mb-6">Update your password to keep your account secure</p>
                    <form @submit.prevent="changePassword" class="space-y-6 max-w-lg">
                        <div>
                            <label class="block font-semibold mb-1">Current Password</label>
                            <input :type="showCurrent ? 'text' : 'password'" x-model="password.current"
                                class="w-full border-pink-200 rounded-lg focus:border-pink-500" required>
                            <button type="button" class="text-xs text-pink-500 mt-1" @click="showCurrent=!showCurrent"
                                x-text="showCurrent ? 'Hide' : 'Show'"></button>
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">New Password</label>
                            <input :type="showNew ? 'text' : 'password'" x-model="password.new"
                                class="w-full border-pink-200 rounded-lg focus:border-pink-500" required>
                            <button type="button" class="text-xs text-pink-500 mt-1" @click="showNew=!showNew"
                                x-text="showNew ? 'Hide' : 'Show'"></button>
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">Confirm New Password</label>
                            <input :type="showConfirm ? 'text' : 'password'" x-model="password.confirm"
                                class="w-full border-pink-200 rounded-lg focus:border-pink-500" required>
                            <button type="button" class="text-xs text-pink-500 mt-1" @click="showConfirm=!showConfirm"
                                x-text="showConfirm ? 'Hide' : 'Show'"></button>
                        </div>
                        <button type="submit"
                            class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-semibold px-6 py-2 rounded-lg"
                            :disabled="loading">
                            <span x-show="!loading">Change Password</span>
                            <span x-show="loading">Changing...</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Notifications Tab -->
            <div x-show="tab==='notifications'" class="transition">
                <div class="bg-white rounded-xl shadow-lg border-pink-100 p-8">
                    <h2 class="text-2xl font-bold mb-2">Notification Preferences</h2>
                    <p class="text-gray-500 mb-6">Choose how you want to receive notifications</p>
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="font-medium">Email Booking Confirmations</span>
                                <p class="text-sm text-gray-600">Receive email confirmations for your bookings</p>
                            </div>
                            <input type="checkbox" x-model="notif.emailBooking" class="accent-pink-500 w-6 h-6">
                        </div>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="font-medium">Email Promotions</span>
                                <p class="text-sm text-gray-600">Receive promotional offers and updates via email</p>
                            </div>
                            <input type="checkbox" x-model="notif.emailPromo" class="accent-pink-500 w-6 h-6">
                        </div>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="font-medium">WhatsApp Reminders</span>
                                <p class="text-sm text-gray-600">Get appointment reminders via WhatsApp</p>
                            </div>
                            <input type="checkbox" x-model="notif.whatsappReminder" class="accent-pink-500 w-6 h-6">
                        </div>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="font-medium">SMS Confirmations</span>
                                <p class="text-sm text-gray-600">Receive SMS confirmations for bookings</p>
                            </div>
                            <input type="checkbox" x-model="notif.smsConfirmation" class="accent-pink-500 w-6 h-6">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        function profileSettings() {
            return {
                tab: 'profile'
            }
        }
    </script>
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: "{{ session('success') }}"
            });
        </script>
    @endif
@endsection
