@extends('layouts.app')
@section('content')
    @php
        use Illuminate\Support\Facades\DB;
        $settings = collect(DB::table('settings')->pluck('value', 'key'));
        $siteName = $settings['site_name'] ?? 'Celine Beauty';
        $siteEmail = $settings['site_email'] ?? 'info@celinebeauty.com';
        $sitePhone = $settings['site_phone'] ?? '';
        $siteAddress = $settings['site_address'] ?? '';
        $openHours = $settings['open_hours'] ?? '';
        $siteDescription = $settings['site_description'] ?? '';
        $categories = ['All', 'Hair', 'Skincare', 'Nails', 'Beauty'];
        $features = [
            [
                'icon' => '<svg class="h-10 w-10 text-pink-500 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
</svg>',
                'title' => 'Expert Professionals',
                'desc' => 'Our certified beauty experts have years of experience and continuous training',
            ],
            [
                'icon' => '<svg class="h-10 w-10 text-pink-500 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
    <path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
</svg>',
                'title' => 'Premium Products',
                'desc' => 'We use only the finest beauty products and state-of-the-art equipment',
            ],
            [
                'icon' => '<svg class="h-10 w-10 text-pink-500 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
    <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6" />
</svg>',
                'title' => 'Home Service',
                'desc' => 'Enjoy professional beauty treatments in the comfort of your own home',
            ],
            [
                'icon' => '<svg class="h-10 w-10 text-pink-500 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
    <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
</svg>',
                'title' => 'Hygiene & Safety',
                'desc' => 'We maintain the highest standards of cleanliness and safety protocols',
            ],
        ];
    @endphp
    <div class="min-h-screen bg-gradient-to-br from-rose-50 via-pink-50 to-purple-50">
        <!-- Navbar, Hero, dan Card At Our Salon/Home Service seperti sebelumnya -->
        @include('landing-parts.hero', ['heroBg' => asset('assets/images/hero-image.png')])

        <!-- Services Section -->
        <section id="services" class="py-20 px-4 sm:px-6 lg:px-8 bg-white">
            <div class="max-w-7xl mx-auto" x-data="{
                activeCategory: 'All',
                categories: [],
                services: [],
                get filteredServices() {
                    if (this.activeCategory === 'All') return this.services;
                    return this.services.filter(s => s.category === this.activeCategory);
                }
            }" x-init="categories = JSON.parse($refs.categoriesJson.textContent);
            services = JSON.parse($refs.servicesJson.textContent);">
                <span x-ref="categoriesJson" class="hidden">@json($categories)</span>
                <span x-ref="servicesJson" class="hidden">@json($services)</span>
                <div class="text-center mb-16">
                    <span
                        class="inline-block bg-pink-100 text-pink-700 border border-pink-200 rounded-full px-4 py-1 text-sm font-semibold mb-4">Our
                        Services</span>
                    <h3 class="text-4xl font-bold text-gray-900 mb-4">Premium Beauty Services</h3>
                    <p class="text-gray-600 max-w-2xl mx-auto text-lg">
                        Discover our comprehensive range of beauty services designed to enhance your natural beauty
                    </p>
                </div>
                <!-- Category Filter -->
                <div class="flex flex-wrap justify-center gap-3 mb-12">
                    <template x-for="cat in categories" :key="cat">
                        <button
                            :class="activeCategory === cat ? 'bg-gradient-to-r from-pink-500 to-purple-600 text-white' :
                                'border-pink-200 text-pink-600 hover:bg-pink-50 border'"
                            class="px-6 py-2 rounded-lg font-semibold" @click="activeCategory = cat"
                            x-text="cat"></button>
                    </template>
                </div>
                <!-- Services Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <template x-for="service in filteredServices" :key="service.id">
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col group hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                            <div class="relative h-48 bg-gradient-to-br from-pink-100 to-purple-100 overflow-hidden">
                                <template x-if="service.image">
                                    <img :src="'/storage/' + (service.image.includes('/') ? service.image : 'services/' + service.image)" alt="Service"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" />
                                </template>
                                <template x-if="!service.image">
                                    <div class="w-full h-full flex items-center justify-center">
                                        <svg class="w-16 h-16 text-pink-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                                    </div>
                                </template>
                                <div class="absolute top-3 left-3 flex gap-2">
                                    <span class="text-xs bg-white/90 backdrop-blur text-pink-600 px-2.5 py-1 rounded-full font-medium shadow-sm" x-text="service.category"></span>
                                    <template x-if="service.home_service">
                                        <span class="text-xs bg-green-500/90 backdrop-blur text-white px-2.5 py-1 rounded-full font-medium shadow-sm">Home</span>
                                    </template>
                                </div>
                            </div>
                            <div class="p-5 flex flex-col flex-1">
                                <h4 class="text-lg font-bold text-gray-800 mb-1" x-text="service.name"></h4>
                                <p class="text-sm text-gray-500 mb-3 line-clamp-2 flex-1" x-text="service.description || 'Premium beauty treatment'"></p>
                                <div class="flex justify-between items-center mb-4">
                                    <div class="flex items-center gap-1 text-sm text-gray-500">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                                        <span x-text="service.duration + ' min'"></span>
                                    </div>
                                    <div class="text-lg font-bold text-pink-600" x-text="'Rp ' + Number(service.price).toLocaleString('id-ID')"></div>
                                </div>
                                <a :href="'{{ route("booking.create") }}'"
                                    class="w-full block bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-4 py-2.5 rounded-xl font-semibold text-center transition-all shadow-md hover:shadow-lg">Book Now</a>
                            </div>
                        </div>
                    </template>
                </div>
            </div>


































            </div>
        </section>

        <!-- Why Choose Us Section -->
        <section id="about" class="py-20 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-pink-50 to-purple-50">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <span
                        class="inline-block bg-pink-100 text-pink-700 border border-pink-200 rounded-full px-4 py-1 text-sm font-semibold mb-4">Why
                        Choose Us</span>
                    <h3 class="text-4xl font-bold text-gray-900 mb-4">Why Choose Celine Beauty?</h3>
                    <p class="text-gray-600 max-w-2xl mx-auto text-lg">
                        We're committed to providing exceptional beauty services with the highest standards
                    </p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach ($features as $feature)
                        <div class="text-center group">
                            {!! $feature['icon'] !!}
                            <h4 class="text-xl font-semibold mb-3">{{ $feature['title'] }}</h4>
                            <p class="text-gray-600">{{ $feature['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Gallery Section (Dynamic from DB) -->
        <section id="gallery" class="py-20 px-4 sm:px-6 lg:px-8 bg-white">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <span
                        class="inline-block bg-pink-100 text-pink-700 border border-pink-200 rounded-full px-4 py-1 text-sm font-semibold mb-4">Our
                        Portfolio</span>
                    <h3 class="text-4xl font-bold text-gray-900 mb-4">Gallery of Our Work</h3>
                    <p class="text-gray-600 max-w-2xl mx-auto text-lg">
                        See the amazing transformations and beautiful results we've achieved for our clients
                    </p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach ($galleries as $g)
                        <div class="group overflow-hidden hover:shadow-2xl transition-all duration-300 cursor-pointer border-pink-100 rounded-2xl shadow-lg"
                            onclick="showGalleryModal('{{ $g->after_image ? asset('storage/gallery/' . $g->after_image) : ($g->before_image ? asset('storage/gallery/' . $g->before_image) : '') }}','{{ $g->before_image ? asset('storage/gallery/' . $g->before_image) : '' }}','{{ htmlspecialchars($g->title, ENT_QUOTES) }}','{{ htmlspecialchars($g->description ?? '', ENT_QUOTES) }}','{{ htmlspecialchars($g->category ?? '', ENT_QUOTES) }}','{{ htmlspecialchars($g->client ?? '', ENT_QUOTES) }}','{{ $g->created_at ? $g->created_at->format('F Y') : '' }}')">
                            <div
                                class="aspect-square bg-gradient-to-br from-pink-100 to-purple-100 flex items-center justify-center relative overflow-hidden">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                </div>
                                <div class="text-center z-10">
                                    <span
                                        class="inline-block bg-white/80 px-2 py-1 rounded text-xs text-pink-600">{{ $g->category ?? 'Gallery' }}</span>
                                </div>
                                @if ($g->after_image)
                                    <img src="{{ asset('storage/gallery/' . $g->after_image) }}" alt="{{ $g->title }}"
                                        class="absolute inset-0 w-full h-full object-cover" />
                                @elseif($g->before_image)
                                    <img src="{{ asset('storage/gallery/' . $g->before_image) }}"
                                        alt="{{ $g->title }}" class="absolute inset-0 w-full h-full object-cover" />
                                @else
                                    <div class="text-pink-400 text-4xl">📷</div>
                                @endif
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-4 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                                    <h4 class="font-semibold text-lg mb-1">{{ $g->title }}</h4>
                                    <p class="text-sm text-gray-200 mb-2">{{ $g->description ?? '' }}</p>
                                    <div class="flex justify-between items-center text-xs">
                                        @if ($g->client)
                                            <span>Client: {{ $g->client }}</span>
                                        @endif
                                        <span>{{ $g->created_at ? $g->created_at->format('F Y') : '' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="py-20 px-4 sm:px-6 lg:px-8 bg-white">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <span
                        class="inline-block bg-pink-100 text-pink-700 border border-pink-200 rounded-full px-4 py-1 text-sm font-semibold mb-4">Testimonials</span>
                    <h3 class="text-4xl font-bold text-gray-900 mb-4">What Our Clients Say</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach ($testimonials as $t)
                        <div class="border-pink-100 hover:shadow-lg transition-shadow border rounded-2xl bg-white p-8">
                            <div class="flex items-center mb-4">
                                @for ($i = 0; $i < 5; $i++)
                                    <svg class="h-4 w-4 text-yellow-400 fill-current {{ $i < $t->rating ? 'opacity-100' : 'opacity-20' }}" viewBox="0 0 20 20">
                                        <polygon points="9.9,1.1 7.6,6.6 1.6,7.5 6.2,11.7 4.9,17.6 9.9,14.4 14.9,17.6 13.6,11.7 18.2,7.5 12.2,6.6" />
                                    </svg>
                                @endfor
                            </div>
                            <p class="text-gray-600 mb-4 italic">"{{ $t->comment }}"</p>
                            <div>
                                <p class="font-semibold">{{ $t->user->name ?? '-' }}</p>
                                <p class="text-sm text-gray-500">
                                    {{ $t->booking && $t->booking->service ? $t->booking->service->name : '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="py-20 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-pink-50 to-purple-50">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <span
                        class="inline-block bg-pink-100 text-pink-700 border border-pink-200 rounded-full px-4 py-1 text-sm font-semibold mb-4">Contact
                        Us</span>
                    <h3 class="text-4xl font-bold text-gray-900 mb-4">Visit Our Salon</h3>
                    <p class="text-gray-600 max-w-2xl mx-auto text-lg">
                        Experience luxury beauty treatments at our modern salon or book our home service
                    </p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div
                        class="text-center border-pink-100 hover:shadow-lg transition-shadow border rounded-2xl bg-white p-8">
                        <div
                            class="bg-gradient-to-r from-pink-500 to-purple-600 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path
                                    d="M17.657 16.657L13.414 12.414a4 4 0 10-5.657 5.657l4.243 4.243a8 8 0 1011.314-11.314l-4.243-4.243a4 4 0 00-5.657 5.657l4.243 4.243z" />
                            </svg>
                        </div>
                        <h4 class="font-semibold mb-3 text-lg">Our Location</h4>
                        <p class="text-gray-600">{{ $siteAddress }}</p>
                    </div>
                    <div
                        class="text-center border-pink-100 hover:shadow-lg transition-shadow border rounded-2xl bg-white p-8">
                        <div
                            class="bg-gradient-to-r from-pink-500 to-purple-600 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        </div>
                        <h4 class="font-semibold mb-3 text-lg">Contact Info</h4>
                        <div class="space-y-2 text-gray-600">
                            <p>WhatsApp: {{ $sitePhone }}</p>
                            <p>Email: {{ $siteEmail }}</p>
                        </div>
                    </div>
                    <div
                        class="text-center border-pink-100 hover:shadow-lg transition-shadow border rounded-2xl bg-white p-8">
                        <div
                            class="bg-gradient-to-r from-pink-500 to-purple-600 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M12 8v4l3 3" />
                            </svg>
                        </div>
                        <h4 class="font-semibold mb-3 text-lg">Opening Hours</h4>
                        <p class="text-gray-600">{{ $openHours }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                    <div>
                        <div class="flex items-center space-x-3 mb-4">
                            <img src="{{ asset('assets/images/logo-celine.png') }}" alt="Celine Beauty Logo"
                                class="h-12 w-12 rounded-lg object-cover">
                            <div>
                                <h5 class="text-xl font-bold">{{ $siteName }}</h5>
                                <p class="text-sm text-gray-400">{{ $siteDescription }}</p>
                            </div>
                        </div>
                        <p class="text-gray-400 text-sm">Your trusted partner for premium beauty treatments and
                            professional care.</p>
                    </div>
                    <div>
                        <h6 class="font-semibold mb-4">Services</h6>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li>Eyelash Extensions</li>
                            <li>Eyebrow Embroidery</li>
                            <li>Nail Care</li>
                            <li>Lash Lift</li>
                            <li>Home Service</li>
                        </ul>
                    </div>
                    <div>
                        <h6 class="font-semibold mb-4">Company</h6>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li>About Us</li>            
                            <li>Contact</li>
                        </ul>
                    </div>
                    <div>
                        <h6 class="font-semibold mb-4">Follow Us</h6>
                        <div class="flex space-x-4">
                            <a href="https://www.instagram.com/eyelashbyceline/" target="_blank"
                                class="w-10 h-10 bg-gradient-to-r from-pink-500 to-purple-600 rounded-full flex items-center justify-center hover:shadow-lg transition-all duration-300 transform hover:scale-110">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 6.62 5.367 11.987 11.988 11.987s11.987-5.367 11.987-11.987C24.004 5.367 18.637.001 12.017.001zM8.449 16.988c-1.297 0-2.448-.49-3.324-1.297C4.198 14.895 3.708 13.744 3.708 12.447s.49-2.448 1.417-3.324c.876-.807 2.027-1.297 3.324-1.297s2.448.49 3.324 1.297c.927.876 1.417 2.027 1.417 3.324s-.49 2.448-1.417 3.324c-.876.807-2.027 1.297-3.324 1.297zm7.83-2.736c-1.297 0-2.448-.49-3.324-1.297-.927-.876-1.417-2.027-1.417-3.324s.49-2.448 1.417-3.324c.876-.807 2.027-1.297 3.324-1.297s2.448.49 3.324 1.297c.927.876 1.417 2.027 1.417 3.324s-.49 2.448-1.417 3.324c-.876.807-2.027 1.297-3.324 1.297z" />
                                </svg>
                            </a>

                            <a href="https://wa.me/{{ str_replace(['+', ' ', '-'], '', $sitePhone) }}" target="_blank"
                                class="w-10 h-10 bg-gradient-to-r from-green-500 to-green-600 rounded-full flex items-center justify-center hover:shadow-lg transition-all duration-300 transform hover:scale-110">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="border-t border-gray-800 pt-8 text-center">
                    <p class="text-gray-400">© 2024 Celine Beauty. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </div>
    <!-- Gallery Modal -->
    <div id="galleryModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm" style="display:none;" onclick="if(event.target===this)closeGalleryModal()">
        <div class="flex items-center justify-center min-h-full p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl relative overflow-hidden animate-fade-in">
                <!-- Close Button -->
                <button onclick="closeGalleryModal()" class="absolute top-4 right-4 z-50 w-8 h-8 bg-gray-100 hover:bg-gray-200 rounded-full flex items-center justify-center text-gray-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <!-- Image Section -->
                <div class="relative bg-gray-900">
                    <img id="modalImage" src="" alt="" class="w-full h-64 sm:h-80 object-contain" />
                    <div id="modalImageButtons" class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
                        <button id="modalAfterBtn" onclick="setModalImage('after')" class="px-4 py-1.5 rounded-full bg-pink-500 text-white text-sm font-medium shadow-lg hover:bg-pink-600 transition">After</button>
                        <button id="modalBeforeBtn" onclick="setModalImage('before')" class="px-4 py-1.5 rounded-full bg-white/90 text-gray-800 text-sm font-medium shadow-lg hover:bg-white transition">Before</button>
                    </div>
                </div>
                <!-- Content -->
                <div class="p-6">
                    <div class="flex items-center gap-3 mb-3">
                        <span id="modalCategory" class="bg-pink-100 text-pink-600 px-3 py-1 rounded-full text-xs font-semibold"></span>
                        <span id="modalDate" class="text-sm text-gray-400"></span>
                    </div>
                    <h2 id="modalTitle" class="text-2xl font-bold text-gray-900 mb-2"></h2>
                    <p id="modalDesc" class="text-gray-600 mb-4"></p>
                    <div id="modalClient" class="hidden items-center gap-2 text-sm text-gray-500 mb-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span>Client: <strong id="modalClientName"></strong></span>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('booking.create') }}" class="flex-1 bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white py-3 rounded-xl font-semibold text-center transition-all shadow-md">Book This Service</a>
                        <button onclick="closeGalleryModal()" class="px-6 py-3 border-2 border-gray-200 text-gray-600 rounded-xl font-semibold hover:bg-gray-50 transition">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        var modalData = {};
        function showGalleryModal(image, beforeImage, title, desc, category, client, date) {
            modalData = { image, beforeImage, title, desc, category, client, date };
            document.getElementById('modalImage').src = image;
            document.getElementById('modalCategory').innerText = category || 'Gallery';
            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalDesc').innerText = desc || 'Beautiful results by our professional team.';
            document.getElementById('modalDate').innerText = date || '';
            if (client) {
                document.getElementById('modalClient').classList.remove('hidden');
                document.getElementById('modalClient').classList.add('flex');
                document.getElementById('modalClientName').innerText = client;
            } else {
                document.getElementById('modalClient').classList.add('hidden');
                document.getElementById('modalClient').classList.remove('flex');
            }
            if (!beforeImage) {
                document.getElementById('modalImageButtons').style.display = 'none';
            } else {
                document.getElementById('modalImageButtons').style.display = 'flex';
            }
            document.getElementById('galleryModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
        function setModalImage(type) {
            if (type === 'before' && modalData.beforeImage) {
                document.getElementById('modalImage').src = modalData.beforeImage;
                document.getElementById('modalAfterBtn').className = 'px-4 py-1.5 rounded-full bg-white/90 text-gray-800 text-sm font-medium shadow-lg hover:bg-white transition';
                document.getElementById('modalBeforeBtn').className = 'px-4 py-1.5 rounded-full bg-pink-500 text-white text-sm font-medium shadow-lg hover:bg-pink-600 transition';
            } else {
                document.getElementById('modalImage').src = modalData.image;
                document.getElementById('modalAfterBtn').className = 'px-4 py-1.5 rounded-full bg-pink-500 text-white text-sm font-medium shadow-lg hover:bg-pink-600 transition';
                document.getElementById('modalBeforeBtn').className = 'px-4 py-1.5 rounded-full bg-white/90 text-gray-800 text-sm font-medium shadow-lg hover:bg-white transition';
            }
        }
        function closeGalleryModal() {
            document.getElementById('galleryModal').style.display = 'none';
            document.body.style.overflow = '';
        }
    </script>
    @endsection
