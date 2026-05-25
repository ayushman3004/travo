{{-- Hero Section with Search --}}
@include('components.hero-search')

{{-- AI Trip Planner CTA --}}
<section class="travo-section py-10 relative">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <a href="{{ route('ai-planner.index') }}"
           class="block bg-gradient-to-r from-travo-green/10 via-emerald-600/5 to-travo-green/10 border border-travo-green/20 rounded-2xl p-6 md:p-8 backdrop-blur-sm hover:border-travo-green/40 transition-all duration-500 group">
            <div class="flex flex-col md:flex-row items-center gap-6 text-center md:text-left">
                <div class="w-16 h-16 rounded-2xl bg-travo-green/20 flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-travo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="text-white font-bold text-lg md:text-xl mb-2 group-hover:text-travo-green transition-colors">✨ Plan Your Perfect Trip with AI</h3>
                    <p class="text-gray-400 text-sm max-w-2xl">Tell us your dream destination, budget, and travel style — our AI will create a personalized day-by-day itinerary with hotels, activities, and packing list.</p>
                </div>
                <div class="flex-shrink-0">
                    <span class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-travo-green/20 text-travo-green font-bold text-sm group-hover:bg-travo-green group-hover:text-white transition-all duration-300">
                        Try AI Planner
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </span>
                </div>
            </div>
        </a>
    </div>
</section>

{{-- Featured Holiday Packages --}}
@if(isset($featuredPackages) && $featuredPackages->count() > 0)
    <section class="travo-section py-12 md:py-20 relative">
        <div class="travo-clouds absolute inset-0"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex items-center justify-between mb-10 reveal">
                <h2 class="travo-heading text-2xl md:text-3xl">Featured Packages</h2>
                <a href="{{ route('packages.index') }}" class="hidden sm:inline-flex items-center gap-1 text-travo-green text-sm font-bold hover:underline">
                    View All
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 stagger-children">
                @foreach($featuredPackages as $package)
                    @include('components.package-card', ['package' => $package])
                @endforeach
            </div>

            <div class="text-center mt-8 sm:hidden">
                <a href="{{ route('packages.index') }}" class="btn-travo inline-flex items-center gap-2">
                    View All Packages
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </section>
@endif

{{-- Top Destinations Section --}}
<section class="travo-section py-16 md:py-24 relative">
    <div class="travo-clouds"></div>

    <div class="absolute top-1/4 right-8 md:right-16 opacity-30 pointer-events-none">
        <svg width="80" height="80" viewBox="0 0 80 80" fill="none">
            @for($i = 0; $i < 5; $i++)
                @for($j = 0; $j < 5; $j++)
                    <line x1="{{ $i*18+4 }}" y1="{{ $j*18 }}" x2="{{ $i*18+4 }}" y2="{{ $j*18+8 }}" stroke="white" stroke-width="1.5"/>
                    <line x1="{{ $i*18 }}" y1="{{ $j*18+4 }}" x2="{{ $i*18+8 }}" y2="{{ $j*18+4 }}" stroke="white" stroke-width="1.5"/>
                @endfor
            @endfor
        </svg>
    </div>

    <div class="absolute bottom-20 left-8 md:left-16 opacity-20 pointer-events-none">
        <svg width="100" height="100" viewBox="0 0 100 100" fill="none">
            @for($i = 0; $i < 8; $i++)
                @for($j = 0; $j < 8; $j++)
                    <circle cx="{{ $i*12+6 }}" cy="{{ $j*12+6 }}" r="1.5" fill="#22c55e"/>
                @endfor
            @endfor
        </svg>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 reveal">
            <h2 class="travo-heading">Top Destinations</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8 stagger-children">
            {{-- Card 1: Bora Bora --}}
            <div class="travo-card group cursor-pointer">
                <div class="p-3 pb-0">
                    <div class="relative h-48 rounded-xl overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1589197331516-4d84b72ebde3?w=600&q=80"
                             alt="Bora Bora"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                             loading="lazy">
                    </div>
                </div>
                <div class="p-4 pt-3">
                    <h3 class="text-gray-900 font-bold text-base mb-1">Trip To Bora Bora</h3>
                    <p class="text-gray-400 text-xs mb-2">14-29 June  |  by Ron Joseph</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-1">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="text-gray-500 text-xs">24 people going</span>
                        </div>
                        <button class="text-red-400 hover:text-red-500 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Card 2: Paris --}}
            <div class="travo-card group cursor-pointer">
                <div class="p-3 pb-0">
                    <div class="relative h-48 rounded-xl overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1511739001486-6bfe10ce65f4?w=600&q=80"
                             alt="Paris"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                             loading="lazy">
                    </div>
                </div>
                <div class="p-4 pt-3">
                    <h3 class="text-gray-900 font-bold text-base mb-1">Trip To Paris</h3>
                    <p class="text-gray-400 text-xs mb-2">19-29 June  |  by Jon Joseph</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-1">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="text-gray-500 text-xs">29 people going</span>
                        </div>
                        <button class="text-red-400 hover:text-red-500 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Card 3: New Zealand --}}
            <div class="travo-card group cursor-pointer">
                <div class="p-3 pb-0">
                    <div class="relative h-48 rounded-xl overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=600&q=80"
                             alt="New Zealand"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                             loading="lazy">
                    </div>
                </div>
                <div class="p-4 pt-3">
                    <h3 class="text-gray-900 font-bold text-base mb-1">Trip To New Zealand</h3>
                    <p class="text-gray-400 text-xs mb-2">01-10 June  |  by Ron Joseph</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-1">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="text-gray-500 text-xs">20 people going</span>
                        </div>
                        <button class="text-red-400 hover:text-red-500 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Card 4: Thailand --}}
            <div class="travo-card group cursor-pointer">
                <div class="p-3 pb-0">
                    <div class="relative h-48 rounded-xl overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?w=600&q=80"
                             alt="Thailand"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                             loading="lazy">
                    </div>
                </div>
                <div class="p-4 pt-3">
                    <h3 class="text-gray-900 font-bold text-base mb-1">Trip To Thailand</h3>
                    <p class="text-gray-400 text-xs mb-2">14-29 June  |  by Ron Joseph</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-1">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="text-gray-500 text-xs">24 people going</span>
                        </div>
                        <button class="text-red-400 hover:text-red-500 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- What People Say About Us — Testimonials --}}
<section class="travo-section py-16 md:py-24 relative" x-data="{ activeSlide: 0 }">
    <div class="absolute inset-0 pointer-events-none opacity-[0.03]">
        <svg viewBox="0 0 1200 600" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
            <ellipse cx="200" cy="200" rx="180" ry="120" stroke="white" stroke-width="1"/>
            <ellipse cx="500" cy="280" rx="120" ry="160" stroke="white" stroke-width="1"/>
            <ellipse cx="800" cy="200" rx="200" ry="100" stroke="white" stroke-width="1"/>
            <ellipse cx="400" cy="420" rx="140" ry="80" stroke="white" stroke-width="1"/>
            <ellipse cx="700" cy="450" rx="160" ry="90" stroke="white" stroke-width="1"/>
            <ellipse cx="1000" cy="300" rx="130" ry="110" stroke="white" stroke-width="1"/>
        </svg>
    </div>

    <div class="absolute top-16 left-8 md:left-20 opacity-20 pointer-events-none">
        <svg width="80" height="80" viewBox="0 0 80 80" fill="none">
            @for($i = 0; $i < 6; $i++)
                @for($j = 0; $j < 6; $j++)
                    <circle cx="{{ $i*12+6 }}" cy="{{ $j*12+6 }}" r="1.5" fill="#22c55e"/>
                @endfor
            @endfor
        </svg>
    </div>

    <div class="absolute bottom-16 right-8 md:right-20 opacity-20 pointer-events-none">
        <svg width="60" height="60" viewBox="0 0 60 60" fill="none">
            @for($i = 0; $i < 4; $i++)
                @for($j = 0; $j < 4; $j++)
                    <line x1="{{ $i*16+4 }}" y1="{{ $j*16 }}" x2="{{ $i*16+4 }}" y2="{{ $j*16+8 }}" stroke="white" stroke-width="1.5"/>
                    <line x1="{{ $i*16 }}" y1="{{ $j*16+4 }}" x2="{{ $i*16+8 }}" y2="{{ $j*16+4 }}" stroke="white" stroke-width="1.5"/>
                @endfor
            @endfor
        </svg>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 reveal">
            <h2 class="travo-heading">What people say about Us.</h2>
        </div>

        <div class="relative overflow-hidden">
            {{-- Slide 1: Moulay Idriss --}}
            <div x-show="activeSlide === 0"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 translate-x-8"
                 x-transition:enter-end="opacity-100 translate-x-0"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12 items-center">

                <div class="space-y-6">
                    <div>
                        <h3 class="font-serif text-2xl md:text-3xl text-white italic mb-4">Moulay Idriss: The Sacred</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">
                            We arrived in Tangier with the ferry from Geneva and had already passed beautiful Chefchaouen. Moulay Idriss would be our next destination before continuing to Fez. We heard that it was considered as an alternative to the Muslim pilgrimage to Mecca by many Moroccans. It was here that Moulay Idriss I, the great-great-great grandson of the Prophet Muhammad, arrived in 789, bringing the religion of Islam to Morocco.
                        </p>
                    </div>
                    <div class="rounded-2xl overflow-hidden h-48 md:h-56 shadow-xl">
                        <img src="https://images.unsplash.com/photo-1553603227-2358aabe821e?w=800&q=80"
                             alt="Moulay Idriss Blue City"
                             class="w-full h-full object-cover"
                             loading="lazy">
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="rounded-2xl overflow-hidden h-56 md:h-64 shadow-xl">
                        <img src="https://images.unsplash.com/photo-1503220317375-aaad61436b1b?w=800&q=80"
                             alt="Desert travelers"
                             class="w-full h-full object-cover"
                             loading="lazy">
                    </div>
                    <div class="bg-white rounded-2xl p-6 shadow-lg">
                        <div class="flex items-center space-x-4 mb-3">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-white text-lg font-bold shadow-md overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&q=80" alt="Eli Smith" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <p class="text-gray-900 font-bold text-sm">Eli Smith</p>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            I've been travelling since the early 70s. Today, the older I get, the more exotic my destinations become.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Slide 2 --}}
            <div x-show="activeSlide === 1"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 translate-x-8"
                 x-transition:enter-end="opacity-100 translate-x-0"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12 items-center">

                <div class="space-y-6">
                    <div>
                        <h3 class="font-serif text-2xl md:text-3xl text-white italic mb-4">Kyoto: Ancient Temples</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">
                            Walking through the bamboo groves of Arashiyama feels like stepping into another world. The ancient temples of Kyoto hold centuries of stories, and every garden is a masterpiece of design and tranquility. The culture, the food, and the people make Japan an unforgettable experience.
                        </p>
                    </div>
                    <div class="rounded-2xl overflow-hidden h-48 md:h-56 shadow-xl">
                        <img src="https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?w=800&q=80"
                             alt="Kyoto Temple"
                             class="w-full h-full object-cover"
                             loading="lazy">
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="rounded-2xl overflow-hidden h-56 md:h-64 shadow-xl">
                        <img src="https://images.unsplash.com/photo-1528164344705-47542687000d?w=800&q=80"
                             alt="Japan garden"
                             class="w-full h-full object-cover"
                             loading="lazy">
                    </div>
                    <div class="bg-white rounded-2xl p-6 shadow-lg">
                        <div class="flex items-center space-x-4 mb-3">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-teal-400 to-cyan-500 flex items-center justify-center text-white text-lg font-bold shadow-md">
                                S
                            </div>
                            <div>
                                <p class="text-gray-900 font-bold text-sm">Sarah Chen</p>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Every trip teaches me something new about the world and about myself. Travel is the best form of education.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Slide 3 --}}
            <div x-show="activeSlide === 2"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 translate-x-8"
                 x-transition:enter-end="opacity-100 translate-x-0"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12 items-center">

                <div class="space-y-6">
                    <div>
                        <h3 class="font-serif text-2xl md:text-3xl text-white italic mb-4">Santorini: The Dream Island</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">
                            The whitewashed buildings of Santorini against the deep blue Aegean Sea create a picture that no camera can truly capture. Watching the sunset from Oia is a spiritual experience. The volcanic beaches, the incredible wine, and the warm hospitality of the Greek people make every moment magical.
                        </p>
                    </div>
                    <div class="rounded-2xl overflow-hidden h-48 md:h-56 shadow-xl">
                        <img src="https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?w=800&q=80"
                             alt="Santorini"
                             class="w-full h-full object-cover"
                             loading="lazy">
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="rounded-2xl overflow-hidden h-56 md:h-64 shadow-xl">
                        <img src="https://images.unsplash.com/photo-1533105079780-92b9be482077?w=800&q=80"
                             alt="Greek island view"
                             class="w-full h-full object-cover"
                             loading="lazy">
                    </div>
                    <div class="bg-white rounded-2xl p-6 shadow-lg">
                        <div class="flex items-center space-x-4 mb-3">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center text-white text-lg font-bold shadow-md">
                                M
                            </div>
                            <div>
                                <p class="text-gray-900 font-bold text-sm">Marco Rivera</p>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            TRAVO helped me discover hidden gems in Greece I would never have found on my own. Absolutely life-changing!
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Carousel Dots --}}
        <div class="flex justify-center space-x-3 mt-10">
            <button @click="activeSlide = 0"
                    class="w-3 h-3 rounded-full transition-all duration-300"
                    :class="activeSlide === 0 ? 'bg-white scale-110' : 'bg-white/30 hover:bg-white/50'"></button>
            <button @click="activeSlide = 1"
                    class="w-3 h-3 rounded-full transition-all duration-300"
                    :class="activeSlide === 1 ? 'bg-white scale-110' : 'bg-white/30 hover:bg-white/50'"></button>
            <button @click="activeSlide = 2"
                    class="w-3 h-3 rounded-full transition-all duration-300"
                    :class="activeSlide === 2 ? 'bg-white scale-110' : 'bg-white/30 hover:bg-white/50'"></button>
        </div>
    </div>
</section>

{{-- We Offer Best Services --}}
<section class="travo-section py-16 md:py-24 relative">
    <div class="absolute top-1/3 right-12 opacity-15 pointer-events-none hidden md:block">
        <svg width="60" height="60" viewBox="0 0 60 60" fill="none">
            @for($i = 0; $i < 4; $i++)
                @for($j = 0; $j < 4; $j++)
                    <line x1="{{ $i*16+4 }}" y1="{{ $j*16 }}" x2="{{ $i*16+4 }}" y2="{{ $j*16+8 }}" stroke="white" stroke-width="1.5"/>
                    <line x1="{{ $i*16 }}" y1="{{ $j*16+4 }}" x2="{{ $i*16+8 }}" y2="{{ $j*16+4 }}" stroke="white" stroke-width="1.5"/>
                @endfor
            @endfor
        </svg>
    </div>

    <div class="absolute bottom-1/3 left-12 opacity-15 pointer-events-none hidden md:block">
        <svg width="50" height="50" viewBox="0 0 50 50" fill="none">
            @for($i = 0; $i < 4; $i++)
                @for($j = 0; $j < 4; $j++)
                    <circle cx="{{ $i*12+6 }}" cy="{{ $j*12+6 }}" r="1.5" fill="#22c55e"/>
                @endfor
            @endfor
        </svg>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 reveal">
            <h2 class="travo-heading">We Offer Best Services</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 stagger-children">
            <div class="travo-service-card text-center group">
                <div class="w-16 h-16 bg-travo-green/10 rounded-2xl flex items-center justify-center mx-auto mb-5 group-hover:bg-travo-green/20 transition-colors duration-300">
                    <svg class="w-8 h-8 text-travo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                </div>
                <h3 class="text-gray-900 font-bold text-lg mb-3">Get Best Prices</h3>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Pay through our application and save thousands and get amazing rewards
                </p>
            </div>

            <div class="travo-service-card text-center group">
                <div class="w-16 h-16 bg-travo-green/10 rounded-2xl flex items-center justify-center mx-auto mb-5 group-hover:bg-travo-green/20 transition-colors duration-300">
                    <svg class="w-8 h-8 text-travo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-gray-900 font-bold text-lg mb-3">Covid Safe</h3>
                <p class="text-gray-500 text-sm leading-relaxed">
                    We have all the curated hotels that have all the precaution for a covid safe environment
                </p>
            </div>

            <div class="travo-service-card text-center group">
                <div class="w-16 h-16 bg-travo-green/10 rounded-2xl flex items-center justify-center mx-auto mb-5 group-hover:bg-travo-green/20 transition-colors duration-300">
                    <svg class="w-8 h-8 text-travo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="text-gray-900 font-bold text-lg mb-3">Flexible Payment</h3>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Enjoy the flexible payment through our app and get rewards on every payment
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Newsletter Subscribe Section --}}
<section class="travo-section py-16 md:py-24 relative">
    <div class="absolute top-8 left-16 opacity-15 pointer-events-none hidden md:block">
        <svg width="60" height="60" viewBox="0 0 60 60" fill="none">
            @for($i = 0; $i < 4; $i++)
                @for($j = 0; $j < 4; $j++)
                    <circle cx="{{ $i*14+7 }}" cy="{{ $j*14+7 }}" r="1.5" fill="#22c55e"/>
                @endfor
            @endfor
        </svg>
    </div>

    <div class="absolute bottom-8 right-16 opacity-15 pointer-events-none hidden md:block">
        <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
            @for($i = 0; $i < 3; $i++)
                @for($j = 0; $j < 3; $j++)
                    <line x1="{{ $i*14+4 }}" y1="{{ $j*14 }}" x2="{{ $i*14+4 }}" y2="{{ $j*14+8 }}" stroke="white" stroke-width="1.5"/>
                    <line x1="{{ $i*14 }}" y1="{{ $j*14+4 }}" x2="{{ $i*14+8 }}" y2="{{ $j*14+4 }}" stroke="white" stroke-width="1.5"/>
                @endfor
            @endfor
        </svg>
    </div>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <div class="reveal">
            <h2 class="travo-heading mb-6">
                Subscribe to get information, latest news and other interesting offers
            </h2>

            <form class="flex flex-col sm:flex-row items-stretch gap-3 max-w-lg mx-auto mt-10">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <input type="email" placeholder="Email"
                           class="w-full pl-12 pr-4 py-3.5 bg-white rounded-lg text-gray-700 placeholder-gray-400 border-none focus:ring-2 focus:ring-travo-green focus:outline-none text-sm"
                           id="newsletter-email">
                </div>
                <button type="submit"
                        class="px-8 py-3.5 bg-travo-green hover:bg-travo-green-dark text-white font-bold text-sm rounded-lg transition-all duration-300 transform hover:scale-105 shadow-md whitespace-nowrap"
                        id="newsletter-subscribe-button">
                    Subscribe
                </button>
            </form>
        </div>
    </div>
</section>
