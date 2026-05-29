{{-- ============================================================
    User Dashboard — Stats, recent activity, saved destinations (Premium TRAVO Design)
    ============================================================ --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="relative min-h-screen -mt-16 md:-mt-20 flex flex-col">

        {{-- Background Image --}}
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1920&q=85"
                 alt="Dashboard background"
                 class="w-full h-full object-cover"
                 style="object-position: center 40%;">
            <div class="absolute inset-0 bg-gradient-to-b from-travo-darkest/75 via-travo-darker/65 to-travo-darkest/95"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-travo-green/8 via-transparent to-ocean-900/20"></div>
        </div>

        {{-- Decorative dots top-right --}}
        <div class="absolute top-36 right-14 opacity-20 pointer-events-none hidden lg:block z-10">
            <svg width="90" height="90" viewBox="0 0 90 90" fill="none">
                @for($i = 0; $i < 6; $i++)
                    @for($j = 0; $j < 6; $j++)
                        <circle cx="{{ $i*14+7 }}" cy="{{ $j*14+7 }}" r="1.8" fill="#22c55e"/>
                    @endfor
                @endfor
            </svg>
        </div>

        {{-- Main Content --}}
        <div class="relative z-10 flex flex-col flex-1 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full" style="padding-top: 140px; padding-bottom: 60px;">

            {{-- Welcome Header --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-travo-green to-emerald-500 flex items-center justify-center text-white text-2xl font-bold overflow-hidden shadow-lg border border-white/10">
                        @if($user->avatar)
                            <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <h1 class="text-3xl md:text-4xl font-display font-bold text-white drop-shadow-md tracking-tight">
                            Welcome back, {{ $user->name }}
                        </h1>
                        <p class="text-gray-300 text-sm mt-1">Here's an overview of your travel activity</p>
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('trips.create') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-travo-green hover:bg-travo-green-dark text-white font-bold text-xs rounded-xl transition-all duration-300 shadow-[0_4px_15px_rgba(34,197,94,0.2)] hover:shadow-[0_6px_20px_rgba(34,197,94,0.35)]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Plan New Trip
                    </a>
                    <a href="{{ route('packages.index') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold text-gray-300 bg-white/5 border border-white/10 hover:bg-white/10 hover:text-white transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                        </svg>
                        Explore Packages
                    </a>
                    <a href="{{ route('profile.edit') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold text-gray-300 bg-white/5 border border-white/10 hover:bg-white/10 hover:text-white transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Edit Profile
                    </a>
                </div>
            </div>

            {{-- Stats Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-12">
                {{-- Stat 1 --}}
                <div class="rounded-2xl p-6 border border-white/10 flex items-center space-x-4 shadow-[0_10px_30px_rgba(0,0,0,0.3)]"
                     style="background: rgba(21, 34, 46, 0.6); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);">
                    <div class="w-14 h-14 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7 text-travo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-3xl font-display font-bold text-white">{{ $totalTrips }}</p>
                        <p class="text-sm text-gray-400">{{ Str::plural('Trip', $totalTrips) }} Planned</p>
                    </div>
                </div>

                {{-- Stat 2 --}}
                <div class="rounded-2xl p-6 border border-white/10 flex items-center space-x-4 shadow-[0_10px_30px_rgba(0,0,0,0.3)]"
                     style="background: rgba(21, 34, 46, 0.6); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);">
                    <div class="w-14 h-14 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7 text-gold-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-3xl font-display font-bold text-white">{{ $totalReviews }}</p>
                        <p class="text-sm text-gray-400">{{ Str::plural('Review', $totalReviews) }} Written</p>
                    </div>
                </div>

                {{-- Stat 3 --}}
                <div class="rounded-2xl p-6 border border-white/10 flex items-center space-x-4 shadow-[0_10px_30px_rgba(0,0,0,0.3)]"
                     style="background: rgba(21, 34, 46, 0.6); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);">
                    <div class="w-14 h-14 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7 text-coral-500 fill-current" viewBox="0 0 24 24">
                            <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-3xl font-display font-bold text-white">{{ $totalSaved }}</p>
                        <p class="text-sm text-gray-400">Saved {{ Str::plural('Destination', $totalSaved) }}</p>
                    </div>
                </div>
            </div>

            {{-- Main Sections Grid --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">

                {{-- Recent Trips Section --}}
                <div class="lg:col-span-2">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-display font-bold text-white tracking-tight">Recent Trips</h2>
                        @if($totalTrips > 0)
                            <a href="{{ route('trips.index') }}"
                               class="inline-flex items-center gap-1 text-sm text-travo-green hover:text-emerald-400 transition-colors font-medium">
                                View All
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        @endif
                    </div>

                    @if($recentTrips->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            @foreach($recentTrips as $trip)
                                @include('components.trip-card', ['trip' => $trip, 'glass' => true])
                            @endforeach
                        </div>
                    @else
                        @include('components.empty-state', [
                            'icon' => null,
                            'title' => 'No trips yet',
                            'description' => 'Plan your first adventure!',
                            'actionUrl' => route('trips.create'),
                            'actionText' => 'Plan a Trip',
                            'glass' => true,
                        ])
                    @endif
                </div>

                {{-- Recent Reviews Section --}}
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-display font-bold text-white tracking-tight">Recent Reviews</h2>
                    </div>

                    @if($recentReviews->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentReviews as $review)
                                <div class="rounded-xl p-5 border border-white/10 shadow-[0_10px_25px_rgba(0,0,0,0.2)]"
                                     style="background: rgba(21, 34, 46, 0.5); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);">
                                    <div class="flex items-center justify-between gap-3 mb-3">
                                        <a href="{{ route('destinations.show', $review->destination_id) }}"
                                           class="text-sm font-semibold text-travo-green hover:text-emerald-400 transition-colors truncate">
                                            {{ $review->destination->name ?? 'Destination' }}
                                        </a>
                                        <div class="flex-shrink-0">
                                            @include('components.star-rating', ['rating' => $review->rating, 'size' => 'xs'])
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-300 leading-relaxed line-clamp-3">{{ $review->comment }}</p>
                                    <p class="text-[10px] text-gray-500 mt-3 font-medium">{{ $review->created_at?->diffForHumans() }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        @include('components.empty-state', [
                            'icon' => null,
                            'title' => 'No reviews yet',
                            'description' => 'Visit destinations and share your experience!',
                            'glass' => true,
                        ])
                    @endif
                </div>
            </div>

            {{-- Saved Destinations Section --}}
            <div>
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-display font-bold text-white tracking-tight">Saved Destinations</h2>
                </div>

                @if($savedDestinations->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($savedDestinations as $saved)
                            @if($saved->destination)
                                @include('components.destination-card', ['destination' => $saved->destination, 'glass' => true])
                            @endif
                        @endforeach
                    </div>
                @else
                    @include('components.empty-state', [
                        'icon' => null,
                        'title' => 'No saved destinations',
                        'description' => 'Bookmark destinations you love to see them here!',
                        'actionUrl' => route('packages.index'),
                        'actionText' => 'Explore Packages',
                        'glass' => true,
                    ])
                @endif
            </div>

        </div>
    </div>

@endsection
