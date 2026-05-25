{{-- ============================================================
    Destination Detail Page — Gallery, Info, Weather, Reviews
    ============================================================ --}}
@extends('layouts.app')

@section('title', $destination->name)
@section('meta_description', Str::limit($destination->description, 160))

@section('content')

    {{-- Hero Image Gallery --}}
    <section class="-mt-16 md:-mt-20" x-data="imageGallery({{ json_encode($destination->images ?? []) }})">
        <div class="relative h-[50vh] md:h-[60vh] overflow-hidden">
            <img :src="activeImage"
                 alt="{{ $destination->name }}"
                 class="w-full h-full object-cover transition-all duration-500">
            <div class="absolute inset-0 gradient-overlay opacity-60"></div>

            {{-- Navigation Arrows --}}
            <template x-if="images.length > 1">
                <div>
                    <button @click="prev" class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/20 backdrop-blur-sm text-white hover:bg-white/40 transition flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                    </button>
                    <button @click="next" class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/20 backdrop-blur-sm text-white hover:bg-white/40 transition flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                    </button>
                </div>
            </template>

            {{-- Overlay Content --}}
            <div class="absolute bottom-0 left-0 right-0 p-6 md:p-10">
                <div class="max-w-7xl mx-auto">
                    <div class="flex items-center space-x-2 mb-3">
                        @include('components.category-badge', ['category' => $destination->category])
                        <span class="text-white/80 text-sm">·</span>
                        <span class="text-white/80 text-sm flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                            {{ $destination->country }}
                        </span>
                    </div>
                    <h1 class="text-3xl md:text-5xl font-display font-bold text-white mb-2">{{ $destination->name }}</h1>
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center space-x-1">
                            @include('components.star-rating', ['rating' => $destination->rating ?? 0, 'size' => 'md'])
                            <span class="text-white/90 font-semibold ml-2">{{ number_format($destination->rating ?? 0, 1) }}</span>
                        </div>
                        <span class="text-white/50">|</span>
                        <span class="text-white/80 text-sm">{{ $destination->reviews()->count() }} {{ Str::plural('review', $destination->reviews()->count()) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Thumbnail Gallery --}}
        @if(count($destination->images ?? []) > 1)
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
                <div class="flex space-x-2 overflow-x-auto pb-2">
                    @foreach($destination->images as $index => $image)
                        <button @click="setActive({{ $index }})"
                                class="flex-shrink-0 w-20 h-14 rounded-lg overflow-hidden border-2 transition-all duration-200"
                                :class="activeIndex === {{ $index }} ? 'border-primary-500 shadow-glow' : 'border-transparent opacity-70 hover:opacity-100'">
                            <img src="{{ $image }}" alt="" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    {{-- Main Content --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-14">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 md:gap-12">

            {{-- Left Column — Description & Reviews --}}
            <div class="lg:col-span-2 space-y-10">

                {{-- Description --}}
                <div>
                    <h2 class="text-2xl font-display font-bold text-primary-950 mb-4">About This Destination</h2>
                    <p class="text-gray-600 leading-relaxed">{{ $destination->description }}</p>
                </div>

                {{-- Key Info Cards --}}
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <div class="bg-primary-50 rounded-xl p-4 text-center">
                        <p class="text-2xl mb-1">💰</p>
                        <p class="text-xs text-gray-500 mb-1">Budget Range</p>
                        <p class="font-semibold text-primary-800 text-sm">{{ $destination->formattedBudget }}</p>
                    </div>
                    <div class="bg-ocean-50 rounded-xl p-4 text-center">
                        <p class="text-2xl mb-1">🗓️</p>
                        <p class="text-xs text-gray-500 mb-1">Best Season</p>
                        <p class="font-semibold text-ocean-800 text-sm">{{ $destination->bestSeason ?? 'Year-round' }}</p>
                    </div>
                    <div class="bg-coral-50 rounded-xl p-4 text-center">
                        <p class="text-2xl mb-1">⭐</p>
                        <p class="text-xs text-gray-500 mb-1">Rating</p>
                        <p class="font-semibold text-coral-800 text-sm">{{ number_format($destination->rating ?? 0, 1) }} / 5.0</p>
                    </div>
                </div>

                {{-- Reviews Section --}}
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-display font-bold text-primary-950">
                            Reviews
                            <span class="text-lg text-gray-400 font-normal">({{ $reviews->total() }})</span>
                        </h2>
                    </div>

                    {{-- Add Review Form (authenticated only) --}}
                    @auth
                        <div class="bg-gray-50 rounded-xl p-5 mb-6 border border-gray-100">
                            <h3 class="font-semibold text-gray-800 mb-3">Write a Review</h3>
                            <form method="POST" action="{{ route('reviews.store') }}">
                                @csrf
                                <input type="hidden" name="destination_id" value="{{ $destination->id }}">

                                {{-- Star Rating Input --}}
                                <div x-data="starRating(0)" class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Your Rating</label>
                                    <div class="flex space-x-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <button type="button"
                                                    @click="setRating({{ $i }})"
                                                    @mouseenter="setHover({{ $i }})"
                                                    @mouseleave="clearHover"
                                                    class="focus:outline-none">
                                                <svg class="w-8 h-8 transition-colors cursor-pointer"
                                                     :class="isActive({{ $i }}) ? 'text-gold-400' : 'text-gray-300'"
                                                     fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            </button>
                                        @endfor
                                    </div>
                                    <input type="hidden" name="rating" :value="rating">
                                    @error('rating') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                {{-- Comment --}}
                                <div class="mb-4">
                                    <label for="review-comment" class="block text-sm font-medium text-gray-700 mb-2">Your Review</label>
                                    <textarea name="comment" id="review-comment" rows="3"
                                              placeholder="Share your experience at this destination..."
                                              class="form-input-styled">{{ old('comment') }}</textarea>
                                    @error('comment') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <button type="submit" class="btn-primary btn-sm">Submit Review</button>
                            </form>
                        </div>
                    @else
                        <div class="bg-gray-50 rounded-xl p-5 mb-6 text-center border border-gray-100">
                            <p class="text-gray-500 text-sm mb-3">Log in to leave a review</p>
                            <a href="{{ route('login') }}" class="btn-primary btn-sm">Log In</a>
                        </div>
                    @endauth

                    {{-- Reviews List --}}
                    @if($reviews->count() > 0)
                        <div class="space-y-4">
                            @foreach($reviews as $review)
                                @include('components.review-card', ['review' => $review])
                            @endforeach
                        </div>
                        <div class="mt-6">
                            {{ $reviews->links() }}
                        </div>
                    @else
                        @include('components.empty-state', [
                            'icon' => '💬',
                            'title' => 'No reviews yet',
                            'description' => 'Be the first to share your experience at this destination!',
                        ])
                    @endif
                </div>
            </div>

            {{-- Right Column — Sidebar --}}
            <div class="space-y-6">

                {{-- Action Buttons --}}
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 space-y-3">
                    @auth
                        <a href="{{ route('trips.create', ['destination' => $destination->id]) }}" class="btn-primary w-full text-center block">
                            ✈️ Plan a Trip Here
                        </a>
                        <form method="POST" action="{{ route('saved-trips.store') }}">
                            @csrf
                            <input type="hidden" name="destination_id" value="{{ $destination->id }}">
                            <input type="hidden" name="type" value="bookmark">
                            <button type="submit" class="btn-secondary w-full {{ $isSaved ? 'bg-coral-50 border-coral-200 text-coral-700' : '' }}">
                                {{ $isSaved ? '❤️ Saved' : '🤍 Save Destination' }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary w-full text-center block">Log in to Plan a Trip</a>
                    @endauth
                </div>

                {{-- Weather Widget --}}
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100"
                     x-data="weatherWidget('{{ $destination->id }}')">
                    <h3 class="font-display font-bold text-gray-800 mb-4 flex items-center">
                        <span class="text-xl mr-2">🌤️</span> Current Weather
                    </h3>

                    {{-- Loading State --}}
                    <template x-if="loading">
                        <div class="space-y-3">
                            <div class="skeleton h-6 w-24"></div>
                            <div class="skeleton h-4 w-32"></div>
                            <div class="skeleton h-4 w-20"></div>
                        </div>
                    </template>

                    {{-- Weather Data --}}
                    <template x-if="!loading && weather && weather.available">
                        <div>
                            <div class="flex items-center space-x-3 mb-4">
                                <img :src="weather.icon_url" :alt="weather.description" class="w-14 h-14">
                                <div>
                                    <p class="text-3xl font-display font-bold text-primary-800" x-text="weather.temperature + '°C'"></p>
                                    <p class="text-sm text-gray-500" x-text="weather.description"></p>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3 text-sm">
                                <div class="bg-gray-50 rounded-lg p-2.5 text-center">
                                    <p class="text-gray-400 text-xs">Feels Like</p>
                                    <p class="font-semibold text-gray-700" x-text="weather.feels_like + '°C'"></p>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-2.5 text-center">
                                    <p class="text-gray-400 text-xs">Humidity</p>
                                    <p class="font-semibold text-gray-700" x-text="weather.humidity + '%'"></p>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-2.5 text-center">
                                    <p class="text-gray-400 text-xs">Wind</p>
                                    <p class="font-semibold text-gray-700" x-text="weather.wind_speed + ' m/s'"></p>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-2.5 text-center">
                                    <p class="text-gray-400 text-xs">City</p>
                                    <p class="font-semibold text-gray-700" x-text="weather.city"></p>
                                </div>
                            </div>
                        </div>
                    </template>

                    {{-- Error / Unavailable State --}}
                    <template x-if="!loading && (!weather || !weather.available)">
                        <div class="text-center py-4">
                            <p class="text-gray-400 text-sm">Weather data unavailable</p>
                            <p class="text-gray-300 text-xs mt-1">Configure your OpenWeather API key</p>
                        </div>
                    </template>
                </div>

                {{-- Location Info --}}
                @if($destination->location)
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                        <h3 class="font-display font-bold text-gray-800 mb-3 flex items-center">
                            <span class="text-xl mr-2">📍</span> Location
                        </h3>
                        <p class="text-sm text-gray-600">{{ $destination->location['address'] ?? $destination->country }}</p>
                        @if(isset($destination->location['lat']) && isset($destination->location['lng']))
                            <p class="text-xs text-gray-400 mt-1">
                                {{ $destination->location['lat'] }}, {{ $destination->location['lng'] }}
                            </p>
                        @endif
                    </div>
                @endif

                {{-- Related Destinations --}}
                @if($related->count() > 0)
                    <div>
                        <h3 class="font-display font-bold text-gray-800 mb-4">Similar Destinations</h3>
                        <div class="space-y-3">
                            @foreach($related as $rel)
                                <a href="{{ route('destinations.show', $rel->id) }}"
                                   class="flex items-center space-x-3 p-3 rounded-xl hover:bg-gray-50 transition-colors group">
                                    <img src="{{ $rel->primaryImage }}" alt="{{ $rel->name }}"
                                         class="w-16 h-12 rounded-lg object-cover flex-shrink-0" loading="lazy">
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-sm text-gray-800 truncate group-hover:text-primary-700 transition-colors">{{ $rel->name }}</p>
                                        <p class="text-xs text-gray-400">{{ $rel->country }}</p>
                                    </div>
                                    <div class="flex items-center text-xs text-gray-500">
                                        <svg class="w-3 h-3 text-gold-400 mr-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                        {{ number_format($rel->rating ?? 0, 1) }}
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection
