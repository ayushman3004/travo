{{-- ============================================================
    Holiday Package Detail Page (Premium TRAVO Design)
    ============================================================ --}}
@extends('layouts.app')

@section('title', $package->title)
@section('meta_description', Str::limit($package->description, 160))

@section('content')

    {{-- Hero Image --}}
    <section class="relative -mt-16 md:-mt-20 h-[45vh] md:h-[55vh] overflow-hidden">
        <img src="{{ $package->imageUrl }}" alt="{{ $package->title }}" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-travo-darkest via-travo-darkest/50 to-transparent"></div>

        <div class="absolute bottom-0 left-0 right-0 p-6 md:p-10">
            <div class="max-w-7xl mx-auto">
                <div class="flex items-center gap-3 mb-3 flex-wrap">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-travo-green text-white">{{ $package->category }}</span>
                    @if($package->featured)
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-gold-400 text-gray-900 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            Featured
                        </span>
                    @endif
                    <span class="text-white/60 text-sm flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        {{ $package->destination }}, {{ $package->country }}
                    </span>
                </div>
                <h1 class="text-3xl md:text-5xl font-display text-white mb-3">{{ $package->title }}</h1>
                <div class="flex items-center gap-4 flex-wrap">
                    <div class="flex items-center gap-1">
                        <svg class="w-4 h-4 text-gold-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <span class="text-white font-semibold">{{ number_format($package->rating, 1) }}</span>
                    </div>
                    <span class="text-white/30">|</span>
                    <span class="text-white/70 text-sm font-medium">{{ $package->duration }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Main Content --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-14">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 md:gap-12">

            {{-- Left Column --}}
            <div class="lg:col-span-2 space-y-8">

                {{-- Key Info Cards --}}
                <div class="grid grid-cols-3 gap-4">
                    <div class="bg-travo-darker/60 rounded-xl p-4 text-center border border-white/5 flex flex-col justify-between">
                        <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center mx-auto mb-2 text-travo-green">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1">Starting From</p>
                        <p class="font-bold text-travo-green text-lg">{{ $package->formattedPrice }}</p>
                    </div>
                    <div class="bg-travo-darker/60 rounded-xl p-4 text-center border border-white/5 flex flex-col justify-between">
                        <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center mx-auto mb-2 text-travo-green">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1">Duration</p>
                        <p class="font-bold text-white text-sm">{{ $package->duration }}</p>
                    </div>
                    <div class="bg-travo-darker/60 rounded-xl p-4 text-center border border-white/5 flex flex-col justify-between">
                        <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center mx-auto mb-2 text-gold-400">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </div>
                        <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1">Rating</p>
                        <p class="font-bold text-white text-sm">{{ number_format($package->rating, 1) }} / 5.0</p>
                    </div>
                </div>

                {{-- Description --}}
                <div>
                    <h2 class="text-xl font-display text-white mb-4">About This Package</h2>
                    <p class="text-gray-400 leading-relaxed">{{ $package->description }}</p>
                </div>

                {{-- Inclusions --}}
                @if($package->inclusions)
                    <div>
                        <h2 class="text-xl font-display text-white mb-4">What's Included</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            @foreach($package->inclusions as $item)
                                <div class="flex items-center gap-2 py-2 px-3 bg-travo-green/5 rounded-lg border border-travo-green/10">
                                    <svg class="w-4 h-4 text-travo-green flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span class="text-sm text-gray-300">{{ $item }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Exclusions --}}
                @if($package->exclusions)
                    <div>
                        <h2 class="text-xl font-display text-white mb-4">Not Included</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            @foreach($package->exclusions as $item)
                                <div class="flex items-center gap-2 py-2 px-3 bg-red-500/5 rounded-lg border border-red-500/10">
                                    <svg class="w-4 h-4 text-red-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    <span class="text-sm text-gray-400">{{ $item }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Reviews Section for Destination --}}
                @if($destination)
                    <div class="border-t border-white/10 pt-8 mt-10">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-2xl font-display font-bold text-white tracking-tight">
                                Reviews for {{ $destination->name }}
                                @if($reviews->count() > 0)
                                    <span class="text-lg text-gray-400 font-normal">({{ $reviews->total() }})</span>
                                @endif
                            </h2>
                        </div>

                        {{-- Write a Review Form --}}
                        @auth
                            <div class="rounded-2xl p-6 border border-white/10 mb-8 shadow-lg"
                                 style="background: rgba(21, 34, 46, 0.4); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);">
                                <h3 class="font-semibold text-white mb-4">Have you visited this place? Write a Review</h3>
                                <form method="POST" action="{{ route('reviews.store') }}">
                                    @csrf
                                    <input type="hidden" name="destination_id" value="{{ $destination->id }}">

                                    {{-- Star Rating Input --}}
                                    <div x-data="starRating(0)" class="mb-4">
                                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Your Rating</label>
                                        <div class="flex space-x-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                <button type="button"
                                                        @click="setRating({{ $i }})"
                                                        @mouseenter="setHover({{ $i }})"
                                                        @mouseleave="clearHover"
                                                        class="focus:outline-none">
                                                    <svg class="w-8 h-8 transition-colors cursor-pointer"
                                                         :class="isActive({{ $i }}) ? 'text-gold-400' : 'text-gray-600'"
                                                         fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                    </svg>
                                                </button>
                                            @endfor
                                        </div>
                                        <input type="hidden" name="rating" :value="rating">
                                        @error('rating') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
                                    </div>

                                    {{-- Comment --}}
                                    <div class="mb-4">
                                        <label for="review-comment" class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Your Review</label>
                                        <textarea name="comment" id="review-comment" rows="3" required
                                                  placeholder="Share your experience at this destination..."
                                                  class="w-full px-4 py-3.5 bg-travo-mid/30 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:border-travo-green focus:ring-1 focus:ring-travo-green/40 transition-all duration-200 text-sm">{{ old('comment') }}</textarea>
                                        @error('comment') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
                                    </div>

                                    <button type="submit"
                                            class="inline-flex items-center justify-center px-5 py-2.5 bg-travo-green hover:bg-travo-green-dark text-white font-bold text-sm rounded-xl transition-all duration-300">
                                        Submit Review
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="rounded-2xl p-6 border border-white/10 mb-8 text-center"
                                 style="background: rgba(21, 34, 46, 0.4); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);">
                                <p class="text-gray-400 text-sm mb-3">Log in to leave a review</p>
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-5 py-2 bg-travo-green hover:bg-travo-green-dark text-white font-bold text-xs rounded-xl transition-all duration-300">Log In</a>
                            </div>
                        @endauth

                        {{-- Reviews List --}}
                        @if($reviews->count() > 0)
                            <div class="space-y-4">
                                @foreach($reviews as $review)
                                    <div class="rounded-xl p-5 border border-white/10 shadow-sm"
                                         style="background: rgba(21, 34, 46, 0.3); backdrop-filter: blur(5px); -webkit-backdrop-filter: blur(5px);">
                                        <div class="flex items-center justify-between gap-3 mb-3">
                                            <div class="flex items-center space-x-2">
                                                <div class="w-8 h-8 rounded-full bg-travo-green/20 border border-travo-green/30 flex items-center justify-center text-travo-green text-xs font-bold">
                                                    {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
                                                </div>
                                                <div>
                                                    <p class="text-sm font-semibold text-white">{{ $review->user->name ?? 'User' }}</p>
                                                </div>
                                            </div>
                                            <div class="flex-shrink-0">
                                                @include('components.star-rating', ['rating' => $review->rating, 'size' => 'xs'])
                                            </div>
                                        </div>
                                        <p class="text-xs text-gray-300 leading-relaxed">{{ $review->comment }}</p>
                                        <p class="text-[10px] text-gray-500 mt-3 font-medium">{{ $review->created_at?->diffForHumans() }}</p>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-6">
                                {{ $reviews->links() }}
                            </div>
                        @else
                            @include('components.empty-state', [
                                'icon' => null,
                                'title' => 'No reviews yet',
                                'description' => 'Be the first to share your experience at this destination!',
                                'glass' => true,
                            ])
                        @endif
                    </div>
                @endif

            </div>

            {{-- Right Column — Sidebar --}}
            <div class="space-y-6">
                {{-- Booking Card --}}
                <div class="bg-travo-darker/60 rounded-2xl p-6 border border-white/5 sticky top-24">
                    <div class="text-center mb-5">
                        <p class="text-3xl font-bold text-travo-green mb-1">{{ $package->formattedPrice }}</p>
                        <p class="text-gray-500 text-xs">per person</p>
                    </div>
                    <div class="space-y-3 mb-5 text-sm">
                        <div class="flex justify-between text-gray-400">
                            <span>Duration</span>
                            <span class="text-white font-medium">{{ $package->duration }}</span>
                        </div>
                        <div class="flex justify-between text-gray-400">
                            <span>Category</span>
                            <span class="text-travo-green font-medium">{{ $package->category }}</span>
                        </div>
                        <div class="flex justify-between text-gray-400">
                            <span>Rating</span>
                            <span class="text-white font-medium flex items-center gap-1">
                                {{ number_format($package->rating, 1) }}
                                <svg class="w-3.5 h-3.5 text-gold-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            </span>
                        </div>
                    </div>
                    <button class="btn-travo w-full mb-3">Book This Package</button>
                    <a href="{{ route('ai-planner.index') }}" class="block w-full text-center py-2.5 rounded-lg text-sm font-semibold text-travo-green bg-travo-green/10 border border-travo-green/20 hover:bg-travo-green/20 transition-all mb-3">
                        Customize with AI
                    </a>

                    {{-- Save Destination --}}
                    @if($destination)
                        <form method="POST" action="{{ route('saved-trips.store') }}" class="w-full">
                            @csrf
                            <input type="hidden" name="destination_id" value="{{ $destination->id }}">
                            <input type="hidden" name="type" value="bookmark">
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200 {{ $isSaved ? 'bg-coral-500/20 border border-coral-500/30 text-coral-400 hover:bg-coral-500/30' : 'bg-white/5 border border-white/10 hover:bg-white/10 text-gray-300 hover:text-white' }}">
                                <svg class="w-4 h-4 {{ $isSaved ? 'fill-current text-coral-500' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                                {{ $isSaved ? 'Saved Destination' : 'Save Destination' }}
                            </button>
                        </form>
                    @endif
                </div>

                {{-- Related Packages --}}
                @if($related->count() > 0)
                    <div>
                        <h3 class="font-display text-white text-lg mb-4">Similar Packages</h3>
                        <div class="space-y-3">
                            @foreach($related as $rel)
                                <a href="{{ route('packages.show', $rel->id) }}"
                                   class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/5 transition-colors group border border-white/5">
                                    <img src="{{ $rel->imageUrl }}" alt="{{ $rel->title }}"
                                         class="w-16 h-12 rounded-lg object-cover flex-shrink-0" loading="lazy">
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-sm text-white truncate group-hover:text-travo-green transition-colors">{{ $rel->title }}</p>
                                        <p class="text-xs text-gray-500">{{ $rel->formattedPrice }} · {{ $rel->duration }}</p>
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
