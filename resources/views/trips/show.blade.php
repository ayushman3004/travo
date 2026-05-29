{{-- ============================================================
    Trip Detail Page — Day-by-day itinerary timeline (Premium TRAVO Design)
    ============================================================ --}}
@extends('layouts.app')

@section('title', 'Trip to ' . ($trip->destination->name ?? 'Unknown'))

@section('content')

    <div class="relative min-h-screen -mt-16 md:-mt-20 flex flex-col">

        {{-- Background Image --}}
        <div class="absolute inset-0 z-0">
            @if($trip->destination)
                <img src="{{ $trip->destination->primaryImage }}" alt="{{ $trip->destination->name }}" class="w-full h-full object-cover">
            @else
                <img src="https://images.unsplash.com/photo-1488085061387-422e29b40080?w=1920&q=85" alt="Travel background" class="w-full h-full object-cover">
            @endif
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
        <div class="relative z-10 flex flex-col flex-1 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto w-full" style="padding-top: 140px; padding-bottom: 60px;">

            {{-- Page Header --}}
            <div class="mb-8">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-travo-green/15 border border-travo-green/25 text-travo-green text-xs font-bold uppercase tracking-widest mb-4 backdrop-blur-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                    Trip Itinerary
                </div>
                <h1 class="text-4xl md:text-5xl font-display font-bold text-white mb-4 drop-shadow-[0_4px_20px_rgba(0,0,0,0.5)] tracking-tight">
                    {{ $trip->destination->name ?? 'Trip' }}, {{ $trip->destination->country ?? '' }}
                </h1>
                
                <div class="flex flex-wrap items-center gap-4 mt-3 text-sm text-gray-300">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-travo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ $trip->days }} {{ Str::plural('day', $trip->days) }}
                    </span>
                    <span class="text-white/20 select-none">|</span>
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-travo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $trip->formattedBudget }}
                    </span>
                    @if($trip->interests && count($trip->interests) > 0)
                        <span class="text-white/20 select-none">|</span>
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-travo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            {{ implode(', ', array_map('ucfirst', $trip->interests)) }}
                        </span>
                    @endif
                </div>
            </div>

            {{-- Action Bar --}}
            <div class="flex items-center justify-between mb-8 pb-6 border-b border-white/10">
                <a href="{{ route('trips.index') }}" class="inline-flex items-center text-sm font-semibold text-gray-400 hover:text-white transition-colors duration-200">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                    Back to My Trips
                </a>
                <div class="flex items-center space-x-3">
                    {{-- Save Itinerary --}}
                    <form method="POST" action="{{ route('saved-trips.store') }}" class="inline">
                        @csrf
                        <input type="hidden" name="destination_id" value="{{ $trip->destination_id }}">
                        <input type="hidden" name="trip_id" value="{{ $trip->id }}">
                        <input type="hidden" name="type" value="itinerary">
                        <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-travo-green hover:bg-travo-green-dark text-white font-bold text-xs rounded-xl transition-all duration-300 hover:shadow-[0_8px_20px_rgba(34,197,94,0.3)]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                            </svg>
                            Save Itinerary
                        </button>
                    </form>

                    {{-- Delete Trip --}}
                    <form method="POST" action="{{ route('trips.destroy', $trip->id) }}" class="inline"
                          onsubmit="return confirm('Are you sure you want to delete this trip?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-red-400 bg-red-500/10 border border-red-500/30 hover:bg-red-500/20 hover:text-red-300 transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Delete
                        </button>
                    </form>
                </div>
            </div>

            {{-- Budget Summary --}}
            <div class="rounded-3xl border border-white/10 p-6 mb-10 shadow-[0_15px_40px_rgba(0,0,0,0.35)]"
                 style="background: rgba(21, 34, 46, 0.6); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);">
                <h2 class="font-display font-bold text-white text-lg mb-5 flex items-center gap-2">
                    <svg class="w-5 h-5 text-travo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    Budget Breakdown
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div class="bg-white/5 border border-white/5 rounded-2xl p-4">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Total Budget</p>
                        <p class="text-2xl font-display font-bold text-travo-green">{{ $trip->formattedBudget }}</p>
                    </div>
                    <div class="bg-white/5 border border-white/5 rounded-2xl p-4">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Daily Budget</p>
                        <p class="text-2xl font-display font-bold text-travo-green">&#8377;{{ number_format($trip->days > 0 ? $trip->budget / $trip->days : 0, 0) }}</p>
                    </div>
                    <div class="bg-white/5 border border-white/5 rounded-2xl p-4">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Duration</p>
                        <p class="text-2xl font-display font-bold text-white">{{ $trip->days }} {{ Str::plural('Day', $trip->days) }}</p>
                    </div>
                </div>
            </div>

            {{-- Day-by-Day Itinerary Timeline --}}
            <h2 class="text-2xl font-display font-bold text-white mb-8 flex items-center gap-2">
                <svg class="w-6 h-6 text-travo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
                Day-by-Day Itinerary
            </h2>

            @if($trip->itinerary && count($trip->itinerary) > 0)
                <div class="relative">
                    {{-- Timeline Line --}}
                    <div class="absolute left-6 top-0 bottom-0 w-0.5 bg-gradient-to-b from-travo-green via-emerald-400 to-ocean-500 hidden md:block opacity-30"></div>

                    <div class="space-y-8">
                        @foreach($trip->itinerary as $day)
                            <div class="relative md:pl-16">
                                {{-- Timeline Dot --}}
                                <div class="absolute left-4 top-7 w-5 h-5 rounded-full bg-travo-green border-4 border-travo-darkest shadow hidden md:block"></div>

                                <div class="rounded-3xl border border-white/10 p-6 shadow-[0_15px_40px_rgba(0,0,0,0.3)] transition-all duration-300 hover:border-travo-green/30"
                                     style="background: rgba(21, 34, 46, 0.65); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);">
                                    
                                    {{-- Day Header --}}
                                    <div class="flex items-center justify-between mb-6 flex-wrap gap-4">
                                        <div>
                                            <span class="inline-flex items-center px-3 py-1 rounded-lg bg-travo-green/15 border border-travo-green/25 text-travo-green text-xs font-bold uppercase tracking-wider mb-2">
                                                Day {{ $day['day'] }}
                                            </span>
                                            <h3 class="text-xl font-display font-bold text-white mt-1">{{ $day['title'] }}</h3>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <span class="text-sm font-bold text-travo-green bg-travo-green/10 border border-travo-green/20 px-3.5 py-1.5 rounded-xl">
                                                &#8377;{{ number_format($day['daily_budget'], 0) }}
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Activities --}}
                                    <div class="space-y-4">
                                        {{-- Morning --}}
                                        <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/5 border border-white/5 hover:bg-white/10 transition-colors duration-200">
                                            <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/25 flex items-center justify-center flex-shrink-0">
                                                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m12.728 12.728l.707.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-xs font-bold text-amber-400 uppercase tracking-widest">Morning</p>
                                                <p class="text-sm text-gray-200 mt-1 font-medium leading-relaxed">{{ $day['morning']['activity'] }}</p>
                                                <p class="text-xs text-gray-400 mt-1.5 flex items-center gap-1">
                                                    <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                    {{ $day['morning']['time'] }}
                                                </p>
                                            </div>
                                        </div>

                                        {{-- Afternoon --}}
                                        <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/5 border border-white/5 hover:bg-white/10 transition-colors duration-200">
                                            <div class="w-10 h-10 rounded-xl bg-sky-500/10 border border-sky-500/25 flex items-center justify-center flex-shrink-0">
                                                <svg class="w-5 h-5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m12.728 12.728l.707.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-xs font-bold text-sky-400 uppercase tracking-widest">Afternoon</p>
                                                <p class="text-sm text-gray-200 mt-1 font-medium leading-relaxed">{{ $day['afternoon']['activity'] }}</p>
                                                <p class="text-xs text-gray-400 mt-1.5 flex items-center gap-1">
                                                    <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                    {{ $day['afternoon']['time'] }}
                                                </p>
                                            </div>
                                        </div>

                                        {{-- Evening --}}
                                        <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/5 border border-white/5 hover:bg-white/10 transition-colors duration-200">
                                            <div class="w-10 h-10 rounded-xl bg-indigo-500/10 border border-indigo-500/25 flex items-center justify-center flex-shrink-0">
                                                <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-xs font-bold text-indigo-400 uppercase tracking-widest">Evening</p>
                                                <p class="text-sm text-gray-200 mt-1 font-medium leading-relaxed">{{ $day['evening']['activity'] }}</p>
                                                <p class="text-xs text-gray-400 mt-1.5 flex items-center gap-1">
                                                    <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                    {{ $day['evening']['time'] }}
                                                </p>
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
                    'icon' => null,
                    'title' => 'No itinerary generated',
                    'description' => 'Something went wrong generating the itinerary. Try creating a new trip.',
                    'glass' => true,
                ])
            @endif
        </div>
    </div>

@endsection
