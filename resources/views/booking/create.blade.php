@extends('layouts.app')
@section('content')
    <div class="min-h-screen bg-gradient-to-br from-rose-50 via-pink-50 to-purple-50 py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8" x-data="bookingForm()">
            <!-- Header -->
            <header class="bg-white/95 backdrop-blur-sm shadow-sm border-b sticky top-0 z-40 mb-8 rounded-xl">
                <div class="flex justify-between items-center h-16 px-4">
                    <div class="flex items-center space-x-3 flex-shrink-0">
                        <img src="{{ asset('assets/images/logo-celine.png') }}" alt="Celine Beauty Logo"
                            class="h-10 w-auto rounded-lg shadow-sm">
                        <div>
                            <h1
                                class="text-lg md:text-xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent whitespace-nowrap">
                                Book Appointment</h1>
                            <p class="text-xs text-gray-500 whitespace-nowrap">Celine Beauty</p>
                        </div>
                    </div>
                    <a href="/dashboard"
                        class="border-pink-200 text-pink-600 hover:bg-pink-50 bg-transparent border px-3 py-2 rounded-lg font-semibold flex items-center gap-2 text-sm md:text-base whitespace-nowrap">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M15 19l-7-7 7-7" />
                        </svg>
                        Back to Dashboard
                    </a>
                </div>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Booking Form -->
                <div class="lg:col-span-2">
                    <form @submit.prevent="submitForm" class="space-y-8 bg-white rounded-xl shadow-xl border-pink-100 p-8">
                        <input type="hidden" name="home_address" x-model="homeAddress">
                        <!-- Service Selection -->
                        <div class="space-y-3">
                            <label class="text-base font-medium">Select Service *</label>
                            <select x-model="selectedServiceId" @change="onServiceChange"
                                class="w-full border-pink-200 rounded-lg focus:border-pink-500">
                                <option value="">Choose a service</option>
                                <template x-for="service in services" :key="service.id">
                                    <option :value="service.id"
                                        x-text="service.name + ' - Rp ' + service.price.toLocaleString('id-ID')"></option>
                                </template>
                            </select>
                            <template x-if="selectedService">
                                <div class="flex items-center gap-2 mt-2">
                                    <span class="text-xs bg-pink-100 text-pink-600 px-2 py-1 rounded"
                                        x-text="selectedService.category"></span>
                                    <template x-if="selectedService.home_service">
                                        <span
                                            class="text-xs border border-green-200 text-green-700 px-2 py-1 rounded flex items-center gap-1"><svg
                                                class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path d="M3 21v-4a2 2 0 012-2h14a2 2 0 012 2v4" />
                                                <path d="M16 3.13a4 4 0 010 7.75" />
                                            </svg> Home Available</span>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <!-- Service Location -->
                        <template x-if="selectedService">
                            <div class="space-y-3">
                                <label class="text-base font-medium">Service Location *</label>
                                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                                    <label
                                        class="flex-1 flex items-center gap-2 p-4 border border-pink-200 rounded-lg cursor-pointer hover:bg-pink-50 min-w-0">
                                        <input type="radio" value="salon" x-model="serviceLocation"
                                            class="accent-pink-500">
                                        <span class="flex items-center gap-2"><svg class="h-5 w-5 text-pink-500"
                                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path
                                                    d="M3 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm0 10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2v-2zm10-10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zm0 10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                            </svg> At Our Salon</span>
                                        <span class="ml-2 text-pink-600 font-medium">Rp <span
                                                x-text="selectedService.price.toLocaleString('id-ID')"></span></span>
                                    </label>
                                    <template x-if="selectedService.home_service">
                                        <label
                                            class="flex-1 flex items-center gap-2 p-4 border border-pink-200 rounded-lg cursor-pointer hover:bg-pink-50 min-w-0">
                                            <input type="radio" value="home" x-model="serviceLocation"
                                                class="accent-pink-500">
                                            <span class="flex items-center gap-2"><svg class="h-5 w-5 text-pink-500"
                                                    fill="none" stroke="currentColor" stroke-width="2"
                                                    viewBox="0 0 24 24">
                                                    <path d="M3 21v-4a2 2 0 012-2h14a2 2 0 012 2v4" />
                                                    <path d="M16 3.13a4 4 0 010 7.75" />
                                                </svg> Home Service</span>
                                            <span class="ml-2 text-pink-600 font-medium">Rp <span
                                                    x-text="selectedService.home_price.toLocaleString('id-ID')"></span></span>
                                        </label>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <!-- Home Address -->
                        <template x-if="serviceLocation === 'home' && selectedService && selectedService.home_service">
                            <div class="space-y-3 bg-blue-50 p-6 rounded-lg border border-blue-200">
                                <div class="flex items-center gap-2 mb-2">
                                    <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                                        <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <label class="text-base font-medium text-blue-800">Home Address *</label>
                                </div>
                                <div class="relative">
                                    <textarea x-model="homeAddress"
                                        class="w-full border-blue-200 focus:border-blue-500 focus:ring-blue-500 rounded-lg bg-white" rows="4"
                                        placeholder="Please enter your complete address including:&#10;• Street address&#10;• City/District&#10;• Postal code&#10;• Landmark (if any)"
                                        required></textarea>
                                </div>
                                <div class="text-sm text-blue-600 flex items-start gap-2">
                                    <svg class="h-4 w-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>Please provide a detailed address to ensure our stylist can find your location
                                        easily.</span>
                                </div>
                            </div>
                        </template>

                        <!-- Stylist Selection -->
                        <div class="space-y-3">
                            <label class="text-base font-medium">Select Stylist *</label>
                            <div class="relative">
                                <button type="button" @click="showStylistDropdown = !showStylistDropdown"
                                    class="w-full border-2 border-pink-200 rounded-lg focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-200 px-4 py-3 text-left flex items-center justify-between bg-white hover:border-pink-300 transition-colors">
                                    <span x-text="selectedStylist ? selectedStylist : 'Choose a stylist'"
                                        class="block truncate"
                                        :class="!selectedStylist ? 'text-gray-400' : 'text-gray-900'"></span>
                                    <svg class="h-5 w-5 text-gray-400 transition-transform duration-200"
                                        :class="showStylistDropdown ? 'rotate-180' : ''" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                <div x-show="showStylistDropdown" @click.away="showStylistDropdown = false"
                                    x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-150"
                                    x-transition:leave-start="opacity-100 scale-100"
                                    x-transition:leave-end="opacity-0 scale-95"
                                    class="absolute z-10 w-full mt-1 bg-white border-2 border-pink-200 rounded-lg shadow-lg max-h-60 overflow-auto">
                                    <div class="py-1">
                                        <template x-for="stylist in filteredStylists" :key="stylist.id">
                                            <button type="button" @click="selectStylist(stylist)"
                                                class="w-full px-4 py-3 text-left hover:bg-pink-50 flex items-center space-x-3 border-b border-gray-100 last:border-b-0 transition-colors">
                                                <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold text-sm"
                                                    :style="'background: linear-gradient(135deg, ' + getInitialsColor(stylist
                                                        .name) + ')'">
                                                    <span x-text="getInitials(stylist.name)"></span>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-medium text-gray-900" x-text="stylist.name">
                                                    </p>
                                                    <p class="text-sm text-gray-500" x-text="stylist.specialty"></p>
                                                    <div class="flex items-center mt-1">
                                                        <template x-for="i in 5" :key="i">
                                                            <svg :class="i <= stylist.rating ? 'text-yellow-400' : 'text-gray-200'"
                                                                class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                                <path
                                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.175c.969 0 1.371 1.24.588 1.81l-3.38 2.455a1 1 0 00-.364 1.118l1.287 3.967c.3.921-.755 1.688-1.54 1.118l-3.38-2.455a1 1 0 00-1.175 0l-3.38 2.455c-.784.57-1.838-.197-1.54-1.118l1.287-3.967a1 1 0 00-.364-1.118L2.049 9.394c-.783-.57-.38-1.81.588-1.81h4.175a1 1 0 00.95-.69l1.286-3.967z">
                                                                </path>
                                                            </svg>
                                                        </template>
                                                        <span class="ml-1 text-xs text-gray-600"
                                                            x-text="stylist.rating"></span>
                                                    </div>
                                                </div>
                                            </button>
                                        </template>
                                        <template x-if="filteredStylists.length === 0">
                                            <div class="px-4 py-3 text-sm text-gray-500 text-center">
                                                No stylists available for this service category
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Date Selection -->
                        <div class="space-y-3">
                            <label class="text-base font-medium">Select Date *</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                                <input type="date" x-model="selectedDate" @change="fetchBookedTimes()"
                                    class="w-full pl-10 pr-4 py-3 border-2 border-pink-200 rounded-lg focus:border-pink-500 focus:ring-2 focus:ring-pink-200 focus:outline-none bg-white hover:border-pink-300 transition-colors"
                                    :min="today" placeholder="Pick a date">
                            </div>
                            <template x-if="selectedDate">
                                <div class="text-sm text-pink-600 bg-pink-50 p-2 rounded border border-pink-200">
                                    <span x-text="formatDate(selectedDate)"></span>
                                </div>
                            </template>
                        </div>

                        <!-- Ganti bagian Select Time -->
                        <div class="mb-6">
                            <label class="block text-base font-medium mb-2">Select Time *</label>
                            <div class="grid grid-cols-4 gap-3">
                                <input type="hidden" name="time" :value="selectedTime" required>
                                @foreach ($bookingTimes as $time)
                                    <div class="border rounded-lg px-4 py-2 text-center transition-all"
                                        :class="bookedTimes.includes('{{ $time->time }}') ? 'bg-gray-100 border-gray-300 text-gray-400 cursor-not-allowed line-through' : (selectedTime === '{{ $time->time }}' ? 'bg-pink-100 border-pink-500 text-pink-700 font-bold shadow cursor-pointer' : 'border-pink-300 text-pink-600 cursor-pointer hover:bg-pink-50')"
                                        @click="if(!bookedTimes.includes('{{ $time->time }}')) selectedTime = '{{ $time->time }}'">
                                        {{ $time->time }}
                                        <span x-show="bookedTimes.includes('{{ $time->time }}')" class="block text-xs text-red-400">Booked</span>
                                    </div>
                                @endforeach

                            </div>
                        </div>

                        <!-- Voucher Code -->
                        <div class="space-y-3">
                            <label class="text-base font-medium">Voucher Code (Optional) — <a href="/vouchers" target="_blank" class="text-pink-500 hover:text-pink-700 underline text-sm">Lihat Voucher Tersedia</a></label>
                            <div class="flex gap-3">
                                <input type="text" x-model="voucherCode" @input="validateVoucher"
                                    class="flex-1 border-pink-200 focus:border-pink-500 rounded-lg"
                                    placeholder="Enter voucher code (e.g., WELCOME10)"
                                    :class="voucherStatus === 'valid' ? 'border-green-500 bg-green-50' :
                                        voucherStatus === 'invalid' ? 'border-red-500 bg-red-50' : ''">
                                <button type="button" @click="applyVoucher"
                                    :disabled="!voucherCode || voucherStatus === 'checking'"
                                    class="px-4 py-2 bg-gradient-to-r from-pink-500 to-purple-600 text-white rounded-lg hover:from-pink-600 hover:to-purple-700 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span x-show="voucherStatus !== 'checking'">Apply</span>
                                    <span x-show="voucherStatus === 'checking'">...</span>
                                </button>
                            </div>

                            <!-- Voucher Status Messages -->
                            <div x-show="voucherStatus === 'valid'"
                                class="text-sm text-green-600 bg-green-50 p-2 rounded-lg">
                                <span x-text="voucherMessage"></span>
                            </div>
                            <div x-show="voucherStatus === 'invalid'"
                                class="text-sm text-red-600 bg-red-50 p-2 rounded-lg">
                                <span x-text="voucherMessage"></span>
                            </div>

                            <!-- Applied Voucher Display -->
                            <div x-show="appliedVoucher" class="bg-green-50 border border-green-200 rounded-lg p-3">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-green-800"
                                            x-text="'Voucher: ' + appliedVoucher.code"></p>
                                        <p class="text-xs text-green-600" x-text="appliedVoucher.description"></p>
                                        <p class="text-sm font-semibold text-green-700">
                                            Discount: -Rp <span x-text="voucherDiscount.toLocaleString('id-ID')"></span>
                                        </p>
                                    </div>
                                    <button type="button" @click="removeVoucher"
                                        class="text-red-500 hover:text-red-700 text-sm font-medium">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="space-y-3">
                            <label class="text-base font-medium">Additional Notes (Optional)</label>
                            <textarea x-model="notes" class="border-pink-200 focus:border-pink-500 rounded-lg w-full" rows="3"
                                placeholder="Any special requests or notes..."></textarea>
                        </div>

                        <!-- Hapus Payment Method Selection di form booking -->

                        <button type="submit"
                            class="w-full bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 py-3 text-lg text-white font-semibold rounded-lg"
                            :disabled="isLoading">
                            <span x-show="!isLoading">Continue to Payment</span>
                            <span x-show="isLoading">Processing...</span>
                        </button>
                    </form>
                </div>

                <!-- Booking Summary -->
                <div class="lg:col-span-1">
                    <div class="sticky top-24 bg-white rounded-xl shadow-xl border-pink-100 p-8 space-y-6">
                        <!-- Customer Info -->
                        <div
                            class="flex items-center space-x-3 p-4 bg-gradient-to-r from-pink-50 to-purple-50 rounded-lg border border-pink-100">
                            <div
                                class="w-10 h-10 bg-gradient-to-r from-pink-500 to-purple-600 rounded-full flex items-center justify-center">
                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M5.121 17.804A9 9 0 1112 21a9 9 0 01-6.879-3.196z" />
                                    <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-medium" x-text="user.name"></p>
                                <p class="text-sm text-gray-600" x-text="user.email"></p>
                            </div>
                        </div>

                        <!-- Service Info -->
                        <template x-if="selectedService">
                            <div class="space-y-3">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-medium text-lg" x-text="selectedService.name"></p>
                                        <span class="text-xs bg-pink-100 text-pink-600 px-2 py-1 rounded mt-1"
                                            x-text="selectedService.category"></span>
                                    </div>
                                </div>
                                <div
                                    class="flex items-center justify-between text-sm text-gray-600 bg-gray-50 p-3 rounded-lg">
                                    <div class="flex items-center"><svg class="h-4 w-4 mr-1" fill="none"
                                            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M12 8v4l3 3" />
                                            <circle cx="12" cy="12" r="10" />
                                        </svg> <span x-text="selectedService.duration + ' minutes'"></span></div>
                                    <div class="flex items-center font-medium text-pink-600"><svg class="h-4 w-4 mr-1"
                                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M12 8v4l3 3" />
                                            <circle cx="12" cy="12" r="10" />
                                        </svg> Rp <span x-text="currentPrice.toLocaleString('id-ID')"></span></div>
                                </div>
                            </div>
                        </template>

                        <!-- Location Info -->
                        <template x-if="selectedService">
                            <div class="p-4 bg-blue-50 rounded-lg border border-blue-100">
                                <div class="flex items-center space-x-2 mb-2">
                                    <template x-if="serviceLocation === 'home'">
                                        <svg class="h-4 w-4 text-blue-600" fill="none" stroke="currentColor"
                                            stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M3 21v-4a2 2 0 012-2h14a2 2 0 012 2v4" />
                                            <path d="M16 3.13a4 4 0 010 7.75" />
                                        </svg>
                                    </template>
                                    <template x-if="serviceLocation === 'salon'">
                                        <svg class="h-4 w-4 text-blue-600" fill="none" stroke="currentColor"
                                            stroke-width="2" viewBox="0 0 24 24">
                                            <path
                                                d="M3 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm0 10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2v-2zm10-10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zm0 10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                        </svg>
                                    </template>
                                    <p class="text-sm font-medium text-blue-800"
                                        x-text="serviceLocation === 'home' ? 'Home Service' : 'At Salon'"></p>
                                </div>
                                <template x-if="serviceLocation === 'home' && homeAddress">
                                    <p class="text-sm text-blue-700" x-text="homeAddress"></p>
                                </template>
                                <template x-if="serviceLocation === 'salon'">
                                    <p class="text-sm text-blue-700">Jl. Batu Belah I No.100D, RT.7/RW.4, Srengseng Sawah, Kec. Jagakarsa, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12630</p>
                                </template>
                            </div>
                        </template>

                        <!-- Stylist Info -->
                        <template x-if="selectedStylist">
                            <div class="p-4 bg-purple-50 rounded-lg border border-purple-100">
                                <p class="text-sm text-purple-600 mb-1">Your Stylist</p>
                                <p class="font-medium text-purple-800" x-text="selectedStylist"></p>
                            </div>
                        </template>

                        <!-- Date & Time -->
                        <template x-if="selectedDate && selectedTime">
                            <div class="p-4 bg-pink-50 rounded-lg border border-pink-100">
                                <p class="text-sm text-pink-600 mb-1">Appointment</p>
                                <p class="font-medium text-pink-800" x-text="formatDate(selectedDate)"></p>
                                <p class="font-medium text-pink-800" x-text="selectedTime"></p>
                            </div>
                        </template>

                        <!-- Total -->
                        <template x-if="selectedService">
                            <div class="border-t pt-4 space-y-3">
                                <!-- Subtotal -->
                                <div class="flex justify-between items-center">
                                    <span class="text-lg font-medium">Subtotal</span>
                                    <span class="text-lg">Rp <span
                                            x-text="currentPrice.toLocaleString('id-ID')"></span></span>
                                </div>

                                <!-- Voucher Discount -->
                                <template x-if="appliedVoucher && voucherDiscount > 0">
                                    <div class="flex justify-between items-center text-green-600">
                                        <span class="text-sm">Voucher Discount (<span
                                                x-text="appliedVoucher.code"></span>)</span>
                                        <span class="text-sm">-Rp <span
                                                x-text="voucherDiscount.toLocaleString('id-ID')"></span></span>
                                    </div>
                                </template>

                                <!-- Final Total -->
                                <div class="flex justify-between items-center text-xl font-bold border-t pt-3">
                                    <span>Total</span>
                                    <span class="text-pink-600">Rp <span
                                            x-text="finalPrice.toLocaleString('id-ID')"></span></span>
                                </div>

                                <template x-if="serviceLocation === 'home' && selectedService.home_service">
                                    <p class="text-sm text-gray-500 mt-1">Includes home service fee</p>
                                </template>

                                <!-- Savings Display -->
                                <template x-if="voucherDiscount > 0">
                                    <div class="bg-green-50 border border-green-200 rounded-lg p-2">
                                        <p class="text-sm text-green-700 font-medium text-center">
                                            🎉 You saved Rp <span x-text="voucherDiscount.toLocaleString('id-ID')"></span>
                                            with this voucher!
                                        </p>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <!-- Payment Method in Summary -->
                        <template x-if="selectedPayment">
                            <div class="p-4 bg-green-50 rounded-lg border border-green-100">
                                <p class="text-sm text-green-600 mb-1">Payment Method</p>
                                <p class="font-medium text-green-800"
                                    x-text="paymentMethods.find(m => m.name === selectedPayment)?.name"></p>
                            </div>
                        </template>

                        <!-- Contact Info -->
                        <div class="text-sm text-gray-600 space-y-2 bg-gray-50 p-4 rounded-lg">
                            <p class="font-medium text-gray-800">Need help?</p>
                            <p>📞 Call: +62 21 1234 5678</p>
                            <p>💬 WhatsApp: +62 812 3456 7890</p>
                            <p>✉️ Email: info@celinebeauty.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        const csrfToken = '{{ csrf_token() }}';

        function bookingForm() {
            return {
                user: {
                    name: '{{ Auth::user()->name }}',
                    email: '{{ Auth::user()->email }}'
                },
                services: @json($services),
                stylists: @json($stylists),
                timeSlots: [
                    '09:00', '09:30', '10:00', '10:30', '11:00', '11:30', '12:00', '12:30', '13:00', '13:30', '14:00',
                    '14:30', '15:00', '15:30', '16:00', '16:30', '17:00', '17:30', '18:00', '18:30', '19:00', '19:30',
                    '20:00',
                ],
                selectedServiceId: '',
                selectedService: null,
                serviceLocation: 'salon',
                homeAddress: '',
                selectedStylist: '',
                selectedStylistName: '',
                selectedDate: '',
                selectedTime: '',
                bookedTimes: [],
                notes: '',
                isLoading: false,
                showStylistDropdown: false,
                paymentMethods: [{
                        id: 'bank',
                        name: 'Transfer Bank',
                        icon: 'bank'
                    },
                    {
                        id: 'ewallet',
                        name: 'E-Wallet (OVO, GoPay, DANA)',
                        icon: 'ewallet'
                    },
                    {
                        id: 'cod',
                        name: 'Bayar di Tempat',
                        icon: 'cod'
                    },
                ],
                selectedPayment: '',
                // Voucher properties
                voucherCode: '',
                voucherStatus: '', // 'checking', 'valid', 'invalid', ''
                voucherMessage: '',
                appliedVoucher: null,
                voucherDiscount: 0,
                voucherValidationTimeout: null,
                get currentPrice() {
                    if (!this.selectedService) return 0;
                    return this.serviceLocation === 'home' ? this.selectedService.home_price : this.selectedService
                        .price;
                },
                get finalPrice() {
                    return Math.max(0, this.currentPrice - this.voucherDiscount);
                },
                get filteredStylists() {
                    if (!this.selectedService) {
                        return this.stylists;
                    }

                    const serviceId = parseInt(this.selectedServiceId);
                    const serviceCategory = this.selectedService.category;

                    // Try specialty match first
                    const categoryMapping = {
                        "Hair": ["hair"],
                        "Skincare": ["skin", "skincare", "facial"],
                        "Nails": ["nail"],
                        "Beauty": ["beauty", "eyelash", "lash", "makeup", "brow"]
                    };
                    const keywords = categoryMapping[serviceCategory] || [];
                    const bySpecialty = this.stylists.filter(stylist => {
                        if (!stylist.specialty) return false;
                        const spec = stylist.specialty.toLowerCase();
                        return keywords.some(k => spec.includes(k));
                    });

                    if (bySpecialty.length > 0) return bySpecialty;

                    // Fallback: always show all stylists
                    return this.stylists;
                },
























































                onServiceChange() {
                    this.selectedService = this.services.find(s => s.id == this.selectedServiceId);
                    if (this.selectedService && !this.selectedService.home_service && this.serviceLocation === 'home') {
                        this.serviceLocation = 'salon';
                    }
                    // Reset stylist selection when service changes
                    this.selectedStylist = '';
                    this.selectedStylistName = '';
                    this.showStylistDropdown = false;
                },
                selectStylist(stylist) {
                    this.selectedStylist = stylist.name;
                    this.selectedStylistName = stylist.name;
                    this.showStylistDropdown = false;
                    this.fetchBookedTimes();
                },
                getInitials(name) {
                    return name.split(' ').map(word => word[0]).join('').toUpperCase();
                },
                getInitialsColor(name) {
                    const colors = [
                        '#EC4899, #BE185D', // Pink
                        '#8B5CF6, #7C3AED', // Purple  
                        '#06B6D4, #0891B2', // Cyan
                        '#10B981, #059669', // Emerald
                        '#F59E0B, #D97706', // Amber
                        '#EF4444, #DC2626', // Red
                    ];
                    const index = name.charCodeAt(0) % colors.length;
                    return colors[index];
                },
                async fetchBookedTimes() {
                    if (!this.selectedStylist || !this.selectedDate) {
                        this.bookedTimes = [];
                        return;
                    }
                    try {
                        const response = await fetch("/api/booking/check-availability", {
                            method: "POST",
                            headers: { "Content-Type": "application/json" },
                            body: JSON.stringify({ stylist: this.selectedStylist, date: this.selectedDate })
                        });
                        const data = await response.json();
                        this.bookedTimes = data.booked_times || [];
                        if (this.bookedTimes.includes(this.selectedTime)) {
                            this.selectedTime = "";
                        }
                    } catch (e) {
                        console.error("Error fetching booked times:", e);
                        this.bookedTimes = [];
                    }
                },
                formatDate(dateStr) {
                    if (!dateStr) return '';
                    const d = new Date(dateStr);
                    return d.toLocaleDateString('en-US', {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    });
                },
                // Voucher methods
                validateVoucher() {
                    // Clear previous timeout
                    if (this.voucherValidationTimeout) {
                        clearTimeout(this.voucherValidationTimeout);
                    }

                    // Reset voucher status if empty
                    if (!this.voucherCode.trim()) {
                        this.voucherStatus = '';
                        this.voucherMessage = '';
                        return;
                    }

                    // Set checking status
                    this.voucherStatus = 'checking';
                    this.voucherMessage = 'Checking voucher...';

                    // Debounce validation
                    this.voucherValidationTimeout = setTimeout(() => {
                        this.checkVoucherWithServer();
                    }, 500);
                },
                async checkVoucherWithServer() {
                    try {
                        const response = await fetch('/validate-voucher-public', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                code: this.voucherCode.trim().toUpperCase(),
                                amount: this.currentPrice
                            })
                        });

                        const data = await response.json();

                        if (data.valid) {
                            this.voucherStatus = 'valid';
                            this.voucherMessage =
                                `Valid voucher! ${data.voucher.formatted_discount} discount available.`;
                        } else {
                            this.voucherStatus = 'invalid';
                            this.voucherMessage = data.message || 'Invalid voucher code';
                        }
                    } catch (error) {
                        this.voucherStatus = 'invalid';
                        this.voucherMessage = 'Error checking voucher. Please try again.';
                        console.error('Voucher validation error:', error);
                    }
                },
                async applyVoucher() {
                    if (this.voucherStatus !== 'valid') {
                        await this.checkVoucherWithServer();
                        if (this.voucherStatus !== 'valid') {
                            return;
                        }
                    }

                    try {
                        const response = await fetch('/validate-voucher-public', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                code: this.voucherCode.trim().toUpperCase(),
                                amount: this.currentPrice
                            })
                        });

                        const data = await response.json();

                        if (data.valid) {
                            this.appliedVoucher = data.voucher;
                            this.voucherDiscount = data.voucher.discount;
                            this.voucherCode = '';
                            this.voucherStatus = '';
                            this.voucherMessage = '';
                            console.log('Voucher applied:', this.appliedVoucher);
                            console.log('Discount amount:', this.voucherDiscount);
                            console.log('Final price should be:', this.finalPrice);
                        }
                    } catch (error) {
                        alert('Error applying voucher. Please try again.');
                        console.error('Apply voucher error:', error);
                    }
                },
                removeVoucher() {
                    this.appliedVoucher = null;
                    this.voucherDiscount = 0;
                    this.voucherCode = '';
                    this.voucherStatus = '';
                    this.voucherMessage = '';
                },
                submitForm() {
                    if (!this.selectedServiceId || !this.selectedDate || !this.selectedTime || !this.selectedStylist) {
                        alert('Please fill all required fields.');
                        return;
                    }
                    if (this.serviceLocation === 'home' && !this.homeAddress.trim()) {
                        alert('Please provide your home address for home service.');
                        return;
                    }
                    this.isLoading = true;
                    // Submit form ke backend
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '/booking';

                    let formHTML = `<input type="hidden" name="_token" value="${csrfToken}">` +
                        `<input type="hidden" name="service_id" value="${this.selectedServiceId}">` +
                        `<input type="hidden" name="stylist" value="${this.selectedStylist}">` +
                        `<input type="hidden" name="location" value="${this.serviceLocation}">` +
                        `<input type="hidden" name="date" value="${this.selectedDate}">` +
                        `<input type="hidden" name="time" value="${this.selectedTime}">` +
                        `<input type="hidden" name="notes" value="${this.notes}">` +
                        `<input type="hidden" name="home_address" value="${this.homeAddress}">`;

                    // Add voucher data if applied
                    if (this.appliedVoucher) {
                        console.log('Submitting with voucher:', this.appliedVoucher.code, 'Discount:', this
                            .voucherDiscount);
                        formHTML += `<input type="hidden" name="voucher_code" value="${this.appliedVoucher.code}">` +
                            `<input type="hidden" name="voucher_discount" value="${this.voucherDiscount}">` +
                            `<input type="hidden" name="original_price" value="${this.currentPrice}">` +
                            `<input type="hidden" name="final_price" value="${this.finalPrice}">`;
                    } else {
                        console.log('No voucher applied');
                        formHTML += `<input type="hidden" name="final_price" value="${this.currentPrice}">`;
                    }

                    form.innerHTML = formHTML;
                    document.body.appendChild(form);
                    form.submit();
                }
            }
        }
    </script>
@endsection
