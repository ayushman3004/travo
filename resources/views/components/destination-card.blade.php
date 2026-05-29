{{-- ============================================================
    Destination Card Component
    Usage: @include('components.destination-card', ['destination' => $dest])
    ============================================================ --}}
@props(['destination', 'glass' => false])

<div class="{{ $glass ? 'group cursor-pointer overflow-hidden rounded-2xl border border-white/10 transition-all duration-300 hover:border-travo-green/30 hover:-translate-y-1 hover:shadow-[0_12px_30px_rgba(0,0,0,0.4)]' : 'card group cursor-pointer' }}"
     style="{{ $glass ? 'background: rgba(21, 34, 46, 0.6); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);' : '' }}">
    <a href="{{ route('destinations.show', $destination->id) }}" class="block">
        {{-- Image Container --}}
        <div class="relative h-56 overflow-hidden">
            <img src="{{ $destination->primaryImage }}"
                 alt="{{ $destination->name }}"
                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                 loading="lazy">

            {{-- Gradient Overlay --}}
            <div class="absolute inset-0 gradient-overlay opacity-60"></div>

            {{-- Category Badge --}}
            <div class="absolute top-3 left-3">
                @include('components.category-badge', ['category' => $destination->category])
            </div>

            {{-- Rating Badge --}}
            @if($destination->rating)
                <div class="absolute top-3 right-3 {{ $glass ? 'bg-travo-darkest/80 border border-white/10' : 'bg-white/90' }} backdrop-blur-sm rounded-lg px-2.5 py-1 flex items-center space-x-1">
                    <svg class="w-4 h-4 text-gold-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                    <span class="text-sm font-semibold {{ $glass ? 'text-white' : 'text-gray-800' }}">{{ number_format($destination->rating, 1) }}</span>
                </div>
            @endif

            {{-- Bookmark Button (if authenticated) --}}
            @auth
                <div class="absolute bottom-3 right-3" @click.prevent.stop>
                    @php
                        $saved = auth()->user()->savedTrips()->where('destination_id', $destination->id)->where('type', 'bookmark')->first();
                    @endphp
                    <div x-data="bookmark({{ $saved ? 'true' : 'false' }}, '{{ $saved ? $saved->id : '' }}')">
                        <button @click="toggle('{{ $destination->id }}')"
                                class="w-9 h-9 rounded-full {{ $glass ? 'bg-travo-darkest/80 border border-white/10 hover:bg-travo-dark text-white' : 'bg-white/80 hover:bg-white text-gray-600' }} backdrop-blur-sm flex items-center justify-center transition-all duration-200 shadow-sm"
                                :class="loading ? 'opacity-50' : ''">
                            <svg class="w-5 h-5 transition-colors duration-200"
                                 :class="saved ? 'text-coral-500 fill-current' : '{{ $glass ? 'text-gray-300' : 'text-gray-600' }}'"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </button>
                    </div>
                </div>
            @endauth
        </div>

        {{-- Card Body --}}
        <div class="p-5">
            {{-- Country --}}
            <div class="flex items-center text-sm {{ $glass ? 'text-gray-400' : 'text-gray-500' }} mb-1.5">
                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                {{ $destination->country }}
            </div>

            {{-- Name --}}
            <h3 class="text-lg font-display font-bold {{ $glass ? 'text-white group-hover:text-travo-green' : 'text-primary-950 group-hover:text-primary-700' }} mb-2 transition-colors">
                {{ $destination->name }}
            </h3>

            {{-- Description --}}
            <p class="text-sm {{ $glass ? 'text-gray-400' : 'text-gray-500' }} line-clamp-2 mb-3">{{ $destination->description }}</p>

            {{-- Footer: Budget + Season --}}
            <div class="flex items-center justify-between pt-3 border-t {{ $glass ? 'border-white/10' : 'border-gray-100' }}">
                <div class="flex items-center text-sm">
                    <svg class="w-4 h-4 mr-1 {{ $glass ? 'text-travo-green' : 'text-green-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    @auth
                        <span class="{{ $glass ? 'text-travo-green font-semibold' : 'text-gray-600 font-medium' }}">{{ $destination->formattedBudget }}</span>
                    @else
                        <a href="{{ route('login') }}" class="text-xs text-primary-500 hover:text-primary-700 font-medium underline decoration-primary-300 underline-offset-2">Login to view pricing</a>
                    @endauth
                </div>
                @if($destination->bestSeason)
                    <span class="text-xs text-gray-400">{{ $destination->bestSeason }}</span>
                @endif
            </div>
        </div>
    </a>
</div>
