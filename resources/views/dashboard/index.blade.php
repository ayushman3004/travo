{{-- ============================================================
    User Dashboard — Stats, recent activity, saved destinations
    ============================================================ --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    {{-- Dashboard Header --}}
    <section class="bg-gradient-to-br from-primary-950 to-ocean-900 py-12 -mt-16 md:-mt-20 pt-28 md:pt-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary-400 to-ocean-500 flex items-center justify-center text-white text-2xl font-bold overflow-hidden shadow-lg">
                    @if($user->avatar)
                        <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    @endif
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-display font-bold text-white">
                        Welcome back, {{ $user->name }}! 👋
                    </h1>
                    <p class="text-primary-200 text-sm mt-1">Here's an overview of your travel activity</p>
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 md:gap-6 mb-10 -mt-8 relative z-10">
            <div class="bg-white rounded-2xl p-6 shadow-card border border-gray-100 flex items-center space-x-4">
                <div class="w-14 h-14 rounded-xl bg-primary-50 flex items-center justify-center text-2xl flex-shrink-0">✈️</div>
                <div>
                    <p class="text-3xl font-display font-bold text-primary-800">{{ $totalTrips }}</p>
                    <p class="text-sm text-gray-500">{{ Str::plural('Trip', $totalTrips) }} Planned</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-card border border-gray-100 flex items-center space-x-4">
                <div class="w-14 h-14 rounded-xl bg-gold-50 flex items-center justify-center text-2xl flex-shrink-0">⭐</div>
                <div>
                    <p class="text-3xl font-display font-bold text-gold-700">{{ $totalReviews }}</p>
                    <p class="text-sm text-gray-500">{{ Str::plural('Review', $totalReviews) }} Written</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-card border border-gray-100 flex items-center space-x-4">
                <div class="w-14 h-14 rounded-xl bg-coral-50 flex items-center justify-center text-2xl flex-shrink-0">❤️</div>
                <div>
                    <p class="text-3xl font-display font-bold text-coral-700">{{ $totalSaved }}</p>
                    <p class="text-sm text-gray-500">Saved {{ Str::plural('Destination', $totalSaved) }}</p>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="flex flex-wrap gap-3 mb-10">
            <a href="{{ route('trips.create') }}" class="btn-primary btn-sm">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                Plan New Trip
            </a>
            <a href="{{ route('destinations.index') }}" class="btn-secondary btn-sm">
                🌍 Explore Destinations
            </a>
            <a href="{{ route('profile.edit') }}" class="btn-secondary btn-sm">
                👤 Edit Profile
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Recent Trips --}}
            <div class="lg:col-span-2">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-display font-bold text-primary-950">Recent Trips</h2>
                    @if($totalTrips > 0)
                        <a href="{{ route('trips.index') }}" class="text-sm text-primary-600 hover:text-primary-800 transition-colors">View All →</a>
                    @endif
                </div>

                @if($recentTrips->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($recentTrips as $trip)
                            @include('components.trip-card', ['trip' => $trip])
                        @endforeach
                    </div>
                @else
                    @include('components.empty-state', [
                        'icon' => '🗺️',
                        'title' => 'No trips yet',
                        'description' => 'Plan your first adventure!',
                        'actionUrl' => route('trips.create'),
                        'actionText' => 'Plan a Trip',
                    ])
                @endif
            </div>

            {{-- Recent Reviews --}}
            <div>
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-display font-bold text-primary-950">Recent Reviews</h2>
                </div>

                @if($recentReviews->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentReviews as $review)
                            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
                                <div class="flex items-center justify-between mb-2">
                                    <a href="{{ route('destinations.show', $review->destination_id) }}" class="text-sm font-semibold text-primary-700 hover:text-primary-900 transition-colors truncate">
                                        {{ $review->destination->name ?? 'Destination' }}
                                    </a>
                                    @include('components.star-rating', ['rating' => $review->rating, 'size' => 'xs'])
                                </div>
                                <p class="text-xs text-gray-500 line-clamp-2">{{ $review->comment }}</p>
                                <p class="text-xs text-gray-400 mt-2">{{ $review->created_at?->diffForHumans() }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    @include('components.empty-state', [
                        'icon' => '💬',
                        'title' => 'No reviews yet',
                        'description' => 'Visit destinations and share your experience!',
                    ])
                @endif
            </div>
        </div>

        {{-- Saved Destinations --}}
        <div class="mt-10">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-xl font-display font-bold text-primary-950">Saved Destinations ❤️</h2>
            </div>

            @if($savedDestinations->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($savedDestinations as $saved)
                        @if($saved->destination)
                            @include('components.destination-card', ['destination' => $saved->destination])
                        @endif
                    @endforeach
                </div>
            @else
                @include('components.empty-state', [
                    'icon' => '🔖',
                    'title' => 'No saved destinations',
                    'description' => 'Bookmark destinations you love to see them here!',
                    'actionUrl' => route('destinations.index'),
                    'actionText' => 'Explore Destinations',
                ])
            @endif
        </div>
    </div>

@endsection
