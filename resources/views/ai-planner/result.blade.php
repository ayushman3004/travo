{{-- ============================================================
    AI Trip Result Page — Display AI-generated itinerary
    ============================================================ --}}
@extends('layouts.app')

@section('title', 'Your AI Trip: ' . ($trip->result['destination'] ?? $trip->destination))
@section('meta_description', 'Your personalized AI-generated travel itinerary.')

@php
    $result = $trip->result;
    $prefs  = $trip->preferences;
@endphp

@section('content')

    {{-- Hero Header --}}
    <section class="relative -mt-16 md:-mt-20 pt-28 md:pt-32 pb-12 md:pb-16 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-travo-darkest via-travo-dark to-travo-darker"></div>
        <div class="travo-clouds absolute inset-0"></div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-travo-green/10 border border-travo-green/20 text-travo-green text-xs font-bold mb-5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                AI Generated
            </div>
            <h1 class="travo-heading mb-3">{{ $result['destination'] ?? $trip->destination }}</h1>
            @if(!empty($result['country']))
                <p class="text-gray-400 text-sm mb-4 flex items-center justify-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                    {{ $result['country'] }}
                </p>
            @endif
            @if(!empty($result['overview']))
                <p class="text-gray-300 text-sm md:text-base max-w-2xl mx-auto leading-relaxed">{{ $result['overview'] }}</p>
            @endif
        </div>
    </section>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 space-y-10 -mt-4">

        {{-- Trip Summary Cards --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-travo-darker/60 rounded-xl p-4 text-center border border-white/5">
                <p class="text-xl mb-1">🗓️</p>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider">Duration</p>
                <p class="text-white font-bold text-sm mt-1">{{ $prefs['duration'] ?? '—' }}</p>
            </div>
            <div class="bg-travo-darker/60 rounded-xl p-4 text-center border border-white/5">
                <p class="text-xl mb-1">👥</p>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider">Travelers</p>
                <p class="text-white font-bold text-sm mt-1">{{ $prefs['travelers'] ?? '—' }}</p>
            </div>
            <div class="bg-travo-darker/60 rounded-xl p-4 text-center border border-white/5">
                <p class="text-xl mb-1">💰</p>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider">Total Budget</p>
                <p class="text-travo-green font-bold text-sm mt-1">${{ number_format($result['budget_breakdown']['total'] ?? 0) }}</p>
            </div>
            <div class="bg-travo-darker/60 rounded-xl p-4 text-center border border-white/5">
                <p class="text-xl mb-1">✈️</p>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider">Style</p>
                <p class="text-white font-bold text-sm mt-1 capitalize">{{ $prefs['travel_style'] ?? '—' }}</p>
            </div>
        </div>

        {{-- Day-by-Day Itinerary --}}
        @if(!empty($result['itinerary']))
            <div>
                <h2 class="text-xl font-serif italic text-white mb-6 flex items-center gap-2">
                    <span class="text-2xl">📋</span> Day-by-Day Itinerary
                </h2>
                <div class="relative space-y-6">
                    {{-- Timeline Line --}}
                    <div class="absolute left-4 top-8 bottom-4 w-0.5 bg-gradient-to-b from-travo-green/60 via-travo-green/20 to-transparent hidden md:block"></div>

                    @foreach($result['itinerary'] as $day)
                        <div class="relative md:pl-12" x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }">
                            {{-- Timeline Dot --}}
                            <div class="absolute left-2.5 top-4 w-3.5 h-3.5 rounded-full bg-travo-green border-2 border-travo-darkest hidden md:block"></div>

                            {{-- Day Card --}}
                            <div class="bg-travo-darker/60 rounded-xl border border-white/5 overflow-hidden hover:border-travo-green/10 transition-all">
                                <button @click="open = !open"
                                        class="w-full flex items-center justify-between p-4 md:p-5 text-left">
                                    <div class="flex items-center gap-3">
                                        <span class="w-8 h-8 rounded-lg bg-travo-green/10 flex items-center justify-center text-travo-green text-xs font-bold">D{{ $day['day'] }}</span>
                                        <div>
                                            <h3 class="text-white font-bold text-sm">Day {{ $day['day'] }}: {{ $day['title'] ?? 'Explore' }}</h3>
                                        </div>
                                    </div>
                                    <svg class="w-4 h-4 text-gray-500 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>

                                <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2">
                                    <div class="px-4 md:px-5 pb-4 md:pb-5 space-y-3">
                                        {{-- Morning --}}
                                        @if(!empty($day['morning']))
                                            <div class="flex gap-3 p-3 rounded-lg bg-amber-500/5 border border-amber-500/10">
                                                <span class="text-lg flex-shrink-0 mt-0.5">🌅</span>
                                                <div>
                                                    <p class="text-xs text-amber-400 font-bold mb-1">Morning · {{ $day['morning']['time'] ?? '8:00 AM - 12:00 PM' }}</p>
                                                    <p class="text-sm text-gray-300">{{ $day['morning']['activity'] ?? '' }}</p>
                                                    @if(!empty($day['morning']['tip']))
                                                        <p class="text-xs text-gray-500 mt-1 italic">💡 {{ $day['morning']['tip'] }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif

                                        {{-- Afternoon --}}
                                        @if(!empty($day['afternoon']))
                                            <div class="flex gap-3 p-3 rounded-lg bg-sky-500/5 border border-sky-500/10">
                                                <span class="text-lg flex-shrink-0 mt-0.5">☀️</span>
                                                <div>
                                                    <p class="text-xs text-sky-400 font-bold mb-1">Afternoon · {{ $day['afternoon']['time'] ?? '1:00 PM - 5:00 PM' }}</p>
                                                    <p class="text-sm text-gray-300">{{ $day['afternoon']['activity'] ?? '' }}</p>
                                                    @if(!empty($day['afternoon']['tip']))
                                                        <p class="text-xs text-gray-500 mt-1 italic">💡 {{ $day['afternoon']['tip'] }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif

                                        {{-- Evening --}}
                                        @if(!empty($day['evening']))
                                            <div class="flex gap-3 p-3 rounded-lg bg-indigo-500/5 border border-indigo-500/10">
                                                <span class="text-lg flex-shrink-0 mt-0.5">🌙</span>
                                                <div>
                                                    <p class="text-xs text-indigo-400 font-bold mb-1">Evening · {{ $day['evening']['time'] ?? '6:00 PM - 10:00 PM' }}</p>
                                                    <p class="text-sm text-gray-300">{{ $day['evening']['activity'] ?? '' }}</p>
                                                    @if(!empty($day['evening']['tip']))
                                                        <p class="text-xs text-gray-500 mt-1 italic">💡 {{ $day['evening']['tip'] }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Budget Breakdown --}}
        @if(!empty($result['budget_breakdown']))
            <div class="bg-travo-darker/60 rounded-2xl p-6 border border-white/5">
                <h2 class="text-xl font-serif italic text-white mb-5 flex items-center gap-2">
                    <span class="text-2xl">💰</span> Budget Breakdown
                </h2>
                <div class="space-y-3">
                    @foreach(['flights' => '✈️ Flights', 'accommodation' => '🏨 Accommodation', 'food' => '🍽️ Food & Dining', 'activities' => '🎯 Activities', 'transportation' => '🚗 Local Transport', 'miscellaneous' => '📦 Miscellaneous'] as $key => $label)
                        @if(isset($result['budget_breakdown'][$key]) && $result['budget_breakdown'][$key] > 0)
                            @php $pct = $result['budget_breakdown']['total'] > 0 ? ($result['budget_breakdown'][$key] / $result['budget_breakdown']['total']) * 100 : 0; @endphp
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-gray-400">{{ $label }}</span>
                                    <span class="text-white font-medium">${{ number_format($result['budget_breakdown'][$key]) }}</span>
                                </div>
                                <div class="h-1.5 bg-white/5 rounded-full overflow-hidden">
                                    <div class="h-full bg-travo-green rounded-full transition-all" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                    <div class="flex justify-between pt-3 border-t border-white/10">
                        <span class="text-white font-bold">Total</span>
                        <span class="text-travo-green font-bold text-lg">${{ number_format($result['budget_breakdown']['total'] ?? 0) }}</span>
                    </div>
                </div>
            </div>
        @endif

        {{-- Hotel Recommendations --}}
        @if(!empty($result['hotel_recommendations']))
            <div>
                <h2 class="text-xl font-serif italic text-white mb-5 flex items-center gap-2">
                    <span class="text-2xl">🏨</span> Hotel Recommendations
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach($result['hotel_recommendations'] as $hotel)
                        <div class="bg-travo-darker/60 rounded-xl p-4 border border-white/5">
                            <h4 class="text-white font-bold text-sm mb-1">{{ $hotel['name'] ?? '' }}</h4>
                            <p class="text-travo-green text-xs font-medium mb-2">{{ $hotel['type'] ?? '' }} · ${{ $hotel['price_per_night'] ?? 0 }}/night</p>
                            <p class="text-gray-400 text-xs leading-relaxed">{{ $hotel['description'] ?? '' }}</p>
                            <div class="flex items-center gap-1 mt-2">
                                <svg class="w-3 h-3 text-gold-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <span class="text-xs text-gray-400">{{ $hotel['rating'] ?? 0 }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Activities --}}
        @if(!empty($result['activities']))
            <div>
                <h2 class="text-xl font-serif italic text-white mb-5 flex items-center gap-2">
                    <span class="text-2xl">🎯</span> Recommended Activities
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($result['activities'] as $act)
                        <div class="flex gap-3 bg-travo-darker/60 rounded-xl p-4 border border-white/5">
                            <div class="w-10 h-10 rounded-lg bg-travo-green/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-travo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h4 class="text-white font-bold text-sm">{{ $act['name'] ?? '' }}</h4>
                                <p class="text-xs text-gray-500 mb-1">{{ $act['category'] ?? '' }} · ~${{ $act['estimated_cost'] ?? 0 }}</p>
                                <p class="text-gray-400 text-xs">{{ $act['description'] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Food Recommendations --}}
        @if(!empty($result['food_recommendations']))
            <div>
                <h2 class="text-xl font-serif italic text-white mb-5 flex items-center gap-2">
                    <span class="text-2xl">🍽️</span> Food & Dining
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach($result['food_recommendations'] as $food)
                        <div class="bg-travo-darker/60 rounded-xl p-4 border border-white/5">
                            <h4 class="text-white font-bold text-sm mb-1">{{ $food['name'] ?? '' }}</h4>
                            <p class="text-xs text-gray-500 mb-2">{{ $food['type'] ?? '' }} · {{ $food['price_range'] ?? '' }}</p>
                            <p class="text-gray-400 text-xs leading-relaxed">{{ $food['description'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Two-Column: Packing + Weather --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Packing Suggestions --}}
            @if(!empty($result['packing_suggestions']))
                <div class="bg-travo-darker/60 rounded-2xl p-6 border border-white/5">
                    <h3 class="text-lg font-serif italic text-white mb-4 flex items-center gap-2">
                        <span class="text-xl">🧳</span> Packing List
                    </h3>
                    <div class="space-y-2">
                        @foreach($result['packing_suggestions'] as $item)
                            <div class="flex items-center gap-2 text-sm" x-data="{ checked: false }">
                                <button @click="checked = !checked"
                                        class="w-4 h-4 rounded border flex items-center justify-center transition-all flex-shrink-0"
                                        :class="checked ? 'bg-travo-green border-travo-green' : 'border-white/20 bg-transparent'">
                                    <svg x-show="checked" class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </button>
                                <span class="transition-all" :class="checked ? 'text-gray-600 line-through' : 'text-gray-300'">{{ $item }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Weather Overview --}}
            @if(!empty($result['weather_overview']))
                <div class="bg-travo-darker/60 rounded-2xl p-6 border border-white/5">
                    <h3 class="text-lg font-serif italic text-white mb-4 flex items-center gap-2">
                        <span class="text-xl">🌤️</span> Weather Overview
                    </h3>
                    <div class="space-y-4">
                        @if(!empty($result['weather_overview']['temperature']))
                            <div>
                                <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1">Temperature</p>
                                <p class="text-white text-sm font-medium">{{ $result['weather_overview']['temperature'] }}</p>
                            </div>
                        @endif
                        @if(!empty($result['weather_overview']['conditions']))
                            <div>
                                <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1">Conditions</p>
                                <p class="text-gray-300 text-sm">{{ $result['weather_overview']['conditions'] }}</p>
                            </div>
                        @endif
                        @if(!empty($result['weather_overview']['what_to_expect']))
                            <div>
                                <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1">What to Expect</p>
                                <p class="text-gray-300 text-sm">{{ $result['weather_overview']['what_to_expect'] }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        {{-- Transportation --}}
        @if(!empty($result['transportation']))
            <div class="bg-travo-darker/60 rounded-2xl p-6 border border-white/5">
                <h2 class="text-xl font-serif italic text-white mb-5 flex items-center gap-2">
                    <span class="text-2xl">🚗</span> Transportation Guide
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @if(!empty($result['transportation']['getting_there']))
                        <div>
                            <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-2">Getting There</p>
                            <p class="text-gray-300 text-sm">{{ $result['transportation']['getting_there'] }}</p>
                        </div>
                    @endif
                    @if(!empty($result['transportation']['local_transport']))
                        <div>
                            <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-2">Local Transport</p>
                            <p class="text-gray-300 text-sm">{{ $result['transportation']['local_transport'] }}</p>
                        </div>
                    @endif
                    @if(!empty($result['transportation']['tips']))
                        <div>
                            <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-2">Tips</p>
                            <p class="text-gray-300 text-sm">{{ $result['transportation']['tips'] }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- Action Buttons --}}
        <div class="flex flex-col sm:flex-row gap-3 justify-center pt-4">
            <a href="{{ route('ai-planner.index') }}"
               class="btn-travo text-center px-8 py-3">
                ✨ Plan Another Trip
            </a>
            <a href="{{ route('packages.index') }}"
               class="px-8 py-3 rounded-lg text-sm font-medium text-center text-gray-300 bg-travo-mid/30 border border-white/5 hover:bg-travo-mid/50 hover:text-white transition-all">
                📦 Browse Packages
            </a>
        </div>
    </div>

@endsection
