{{-- ============================================================
    My Trips Listing Page
    ============================================================ --}}
@extends('layouts.app')

@section('title', 'My Trips')

@section('content')

    <section class="bg-gradient-to-br from-primary-950 to-ocean-900 py-12 -mt-16 md:-mt-20 pt-28 md:pt-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between">
                <div>
                    <h1 class="text-3xl font-display font-bold text-white mb-2">My Trips ✈️</h1>
                    <p class="text-primary-200">Your planned travel itineraries</p>
                </div>
                <a href="{{ route('trips.create') }}" class="btn-coral mt-4 sm:mt-0">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    Plan New Trip
                </a>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @if($trips->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($trips as $trip)
                    @include('components.trip-card', ['trip' => $trip])
                @endforeach
            </div>

            <div class="mt-10">
                {{ $trips->links() }}
            </div>
        @else
            @include('components.empty-state', [
                'icon' => '🗺️',
                'title' => 'No trips planned yet',
                'description' => 'Start planning your next adventure! Create your first trip itinerary.',
                'actionUrl' => route('trips.create'),
                'actionText' => 'Plan Your First Trip',
            ])
        @endif
    </div>

@endsection
