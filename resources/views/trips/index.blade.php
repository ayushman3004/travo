{{-- ============================================================
    My Trips Listing Page (Premium TRAVO Design)
    ============================================================ --}}
@extends('layouts.app')

@section('title', 'My Trips')

@section('content')

    <div class="relative min-h-screen -mt-16 md:-mt-20 flex flex-col">

        {{-- Background Image --}}
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=1920&q=85"
                 alt="My Trips background"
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

        {{-- Content --}}
        <div class="relative z-10 flex flex-col flex-1 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full" style="padding-top: 140px; padding-bottom: 60px;">

            {{-- Page Header --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 mb-12">
                <div>
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-travo-green/15 border border-travo-green/25 text-travo-green text-xs font-bold uppercase tracking-widest mb-4 backdrop-blur-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        Travel Itineraries
                    </div>
                    <h1 class="text-4xl md:text-5xl font-display font-bold text-white mb-2 drop-shadow-[0_4px_20px_rgba(0,0,0,0.5)] tracking-tight">
                        My Trips
                    </h1>
                    <p class="text-gray-300 text-sm md:text-base max-w-md leading-relaxed">
                        Explore, manage, and follow your customized day-by-day itineraries.
                    </p>
                </div>
                <div class="flex-shrink-0">
                    <a href="{{ route('trips.create') }}"
                       class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-travo-green hover:bg-travo-green-dark text-white font-bold text-sm rounded-xl transition-all duration-300 hover:shadow-[0_8px_30px_rgba(34,197,94,0.35)]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Plan New Trip
                    </a>
                </div>
            </div>

            {{-- Trips Grid / Empty State --}}
            <div class="flex-1">
                @if($trips->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($trips as $trip)
                            @include('components.trip-card', ['trip' => $trip, 'glass' => true])
                        @endforeach
                    </div>

                    @if($trips->hasPages())
                        <div class="mt-12 backdrop-blur-md bg-travo-mid/20 rounded-2xl p-4 border border-white/10 shadow-lg">
                            {{ $trips->links() }}
                        </div>
                    @endif
                @else
                    <div class="max-w-md mx-auto">
                        @include('components.empty-state', [
                            'icon' => null,
                            'title' => 'No trips planned yet',
                            'description' => 'Start planning your next adventure! Create your first trip itinerary.',
                            'actionUrl' => route('trips.create'),
                            'actionText' => 'Plan Your First Trip',
                            'glass' => true,
                        ])
                    </div>
                @endif
            </div>

        </div>
    </div>

@endsection
