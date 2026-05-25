{{-- ============================================================
    Trip Detail Page — Day-by-day itinerary timeline
    ============================================================ --}}
@extends('layouts.app')

@section('title', 'Trip to ' . ($trip->destination->name ?? 'Unknown'))

@section('content')

    {{-- Hero Banner --}}
    <section class="relative h-64 md:h-80 -mt-16 md:-mt-20 overflow-hidden">
        @if($trip->destination)
            <img src="{{ $trip->destination->primaryImage }}" alt="{{ $trip->destination->name }}" class="w-full h-full object-cover">
        @endif
        <div class="absolute inset-0 gradient-overlay-full"></div>
        <div class="absolute bottom-0 left-0 right-0 p-6 md:p-10">
            <div class="max-w-5xl mx-auto">
                <p class="text-primary-200 text-sm mb-1">Your Trip Itinerary</p>
                <h1 class="text-2xl md:text-4xl font-display font-bold text-white">
                    {{ $trip->destination->name ?? 'Trip' }}, {{ $trip->destination->country ?? '' }}
                </h1>
                <div class="flex flex-wrap items-center gap-4 mt-3 text-sm text-white/80">
                    <span>📅 {{ $trip->days }} {{ Str::plural('day', $trip->days) }}</span>
                    <span>💰 {{ $trip->formattedBudget }}</span>
                    @if($trip->interests && count($trip->interests) > 0)
                        <span>🎯 {{ implode(', ', array_map('ucfirst', $trip->interests)) }}</span>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-14">

        {{-- Action Bar --}}
        <div class="flex items-center justify-between mb-8">
            <a href="{{ route('trips.index') }}" class="text-sm text-gray-500 hover:text-primary-600 transition-colors flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                Back to My Trips
            </a>
            <div class="flex items-center space-x-3">
                {{-- Save Trip --}}
                <form method="POST" action="{{ route('saved-trips.store') }}" class="inline">
                    @csrf
                    <input type="hidden" name="destination_id" value="{{ $trip->destination_id }}">
                    <input type="hidden" name="trip_id" value="{{ $trip->id }}">
                    <input type="hidden" name="type" value="itinerary">
                    <button type="submit" class="btn-secondary btn-sm">
                        🔖 Save Itinerary
                    </button>
                </form>
                {{-- Delete Trip --}}
                <form method="POST" action="{{ route('trips.destroy', $trip->id) }}" class="inline"
                      onsubmit="return confirm('Are you sure you want to delete this trip?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-sm px-4 py-2 text-sm text-red-500 border border-red-200 rounded-xl hover:bg-red-50 transition-colors">
                        🗑️ Delete
                    </button>
                </form>
            </div>
        </div>

        {{-- Budget Summary --}}
        <div class="bg-gradient-to-r from-primary-50 to-ocean-50 rounded-2xl p-6 mb-10 border border-primary-100">
            <h2 class="font-display font-bold text-primary-900 mb-4">💰 Budget Breakdown</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Total Budget</p>
                    <p class="text-xl font-bold text-primary-800">{{ $trip->formattedBudget }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Daily Budget</p>
                    <p class="text-xl font-bold text-ocean-700">${{ number_format($trip->days > 0 ? $trip->budget / $trip->days : 0, 0) }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Duration</p>
                    <p class="text-xl font-bold text-coral-700">{{ $trip->days }} {{ Str::plural('Day', $trip->days) }}</p>
                </div>
            </div>
        </div>

        {{-- Day-by-Day Itinerary Timeline --}}
        <h2 class="text-2xl font-display font-bold text-primary-950 mb-8">📋 Day-by-Day Itinerary</h2>

        @if($trip->itinerary && count($trip->itinerary) > 0)
            <div class="relative">
                {{-- Timeline Line --}}
                <div class="absolute left-6 top-0 bottom-0 w-0.5 bg-gradient-to-b from-primary-300 via-ocean-300 to-coral-300 hidden md:block"></div>

                <div class="space-y-8">
                    @foreach($trip->itinerary as $day)
                        <div class="relative md:pl-16">
                            {{-- Timeline Dot --}}
                            <div class="absolute left-4 top-6 w-5 h-5 rounded-full bg-primary-500 border-4 border-white shadow hidden md:block"></div>

                            <div class="bg-white rounded-2xl shadow-card p-6 border border-gray-100 hover:shadow-card-hover transition-shadow duration-300">
                                {{-- Day Header --}}
                                <div class="flex items-center justify-between mb-5">
                                    <div>
                                        <span class="badge-primary mb-1">Day {{ $day['day'] }}</span>
                                        <h3 class="text-lg font-display font-bold text-primary-900 mt-1">{{ $day['title'] }}</h3>
                                    </div>
                                    <span class="text-sm text-green-600 font-semibold bg-green-50 px-3 py-1 rounded-lg">
                                        ${{ number_format($day['daily_budget'], 0) }}
                                    </span>
                                </div>

                                {{-- Activities --}}
                                <div class="space-y-4">
                                    {{-- Morning --}}
                                    <div class="flex items-start space-x-3 p-3 rounded-xl bg-amber-50/50">
                                        <span class="text-xl flex-shrink-0">{{ $day['morning']['icon'] }}</span>
                                        <div>
                                            <p class="text-xs font-semibold text-amber-700 uppercase tracking-wide">Morning</p>
                                            <p class="text-sm text-gray-700 mt-0.5">{{ $day['morning']['activity'] }}</p>
                                            <p class="text-xs text-gray-400 mt-1">{{ $day['morning']['time'] }}</p>
                                        </div>
                                    </div>

                                    {{-- Afternoon --}}
                                    <div class="flex items-start space-x-3 p-3 rounded-xl bg-sky-50/50">
                                        <span class="text-xl flex-shrink-0">{{ $day['afternoon']['icon'] }}</span>
                                        <div>
                                            <p class="text-xs font-semibold text-sky-700 uppercase tracking-wide">Afternoon</p>
                                            <p class="text-sm text-gray-700 mt-0.5">{{ $day['afternoon']['activity'] }}</p>
                                            <p class="text-xs text-gray-400 mt-1">{{ $day['afternoon']['time'] }}</p>
                                        </div>
                                    </div>

                                    {{-- Evening --}}
                                    <div class="flex items-start space-x-3 p-3 rounded-xl bg-indigo-50/50">
                                        <span class="text-xl flex-shrink-0">{{ $day['evening']['icon'] }}</span>
                                        <div>
                                            <p class="text-xs font-semibold text-indigo-700 uppercase tracking-wide">Evening</p>
                                            <p class="text-sm text-gray-700 mt-0.5">{{ $day['evening']['activity'] }}</p>
                                            <p class="text-xs text-gray-400 mt-1">{{ $day['evening']['time'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            @include('components.empty-state', [
                'icon' => '📋',
                'title' => 'No itinerary generated',
                'description' => 'Something went wrong generating the itinerary. Try creating a new trip.',
            ])
        @endif
    </div>

@endsection
