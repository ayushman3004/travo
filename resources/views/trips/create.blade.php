{{-- ============================================================
    Trip Creation Form — Plan a new trip (Premium TRAVO Design)
    ============================================================ --}}
@extends('layouts.app')

@section('title', 'Plan a Trip')

@section('content')

    {{-- Full-page hero wrapper --}}
    <div class="relative min-h-screen -mt-16 md:-mt-20 flex flex-col">

        {{-- Background Image --}}
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=1920&q=85"
                 alt="Beautiful travel destination"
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

        {{-- Decorative crosses bottom-left --}}
        <div class="absolute bottom-24 left-12 opacity-15 pointer-events-none hidden lg:block z-10">
            <svg width="70" height="70" viewBox="0 0 70 70" fill="none">
                @for($i = 0; $i < 4; $i++)
                    @for($j = 0; $j < 4; $j++)
                        <line x1="{{ $i*18+5 }}" y1="{{ $j*18 }}" x2="{{ $i*18+5 }}" y2="{{ $j*18+10 }}" stroke="white" stroke-width="1.5"/>
                        <line x1="{{ $i*18 }}" y1="{{ $j*18+5 }}" x2="{{ $i*18+10 }}" y2="{{ $j*18+5 }}" stroke="white" stroke-width="1.5"/>
                    @endfor
                @endfor
            </svg>
        </div>

        {{-- Content --}}
        <div class="relative z-10 flex flex-col flex-1 px-4 sm:px-6 lg:px-8" style="padding-top: 140px; padding-bottom: 60px;">

            {{-- Page Header --}}
            <div class="text-center mb-12">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-travo-green/15 border border-travo-green/25 text-travo-green text-xs font-bold uppercase tracking-widest mb-6 backdrop-blur-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/>
                    </svg>
                    Trip Planner
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-bold text-white mb-5 drop-shadow-[0_4px_20px_rgba(0,0,0,0.5)] tracking-tight">
                    Plan Your Trip
                </h1>
                <p class="text-gray-300 text-base md:text-lg max-w-lg mx-auto leading-relaxed">
                    Choose a destination, set your budget and days — we'll craft a personalized day-by-day itinerary for you.
                </p>
            </div>

            {{-- Glass Form Card --}}
            <div class="max-w-2xl w-full mx-auto">
                <div class="rounded-3xl overflow-hidden border border-white/10 shadow-[0_32px_80px_rgba(0,0,0,0.5)]"
                     style="background: rgba(21, 34, 46, 0.75); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);">

                    {{-- Top accent bar --}}
                    <div class="h-1 bg-gradient-to-r from-travo-green via-emerald-400 to-travo-green"></div>

                    <form method="POST" action="{{ route('trips.store') }}" class="px-8 pt-10 pb-8 md:px-12 md:pt-12 md:pb-10 space-y-8">
                        @csrf

                        {{-- Destination --}}
                        <div>
                            <label for="destination_id" class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">
                                Choose Destination <span class="text-travo-green">*</span>
                            </label>
                            <div class="relative">
                                <select name="destination_id" id="destination_id" required
                                        class="w-full px-4 py-3.5 bg-travo-mid/30 border border-white/10 rounded-xl text-white focus:border-travo-green focus:ring-1 focus:ring-travo-green/40 transition-all duration-200 appearance-none text-sm">
                                    <option value="" class="bg-travo-dark text-gray-400">Select a destination...</option>
                                    @foreach($destinations as $dest)
                                        <option value="{{ $dest->id }}"
                                                {{ old('destination_id', request('destination')) === (string)$dest->id ? 'selected' : '' }}
                                                class="bg-travo-dark text-white">
                                            {{ $dest->name }} — {{ $dest->country }} ({{ $dest->category }})
                                        </option>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                            @error('destination_id') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        {{-- Days & Budget --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="days" class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">
                                    Number of Days <span class="text-travo-green">*</span>
                                </label>
                                <input type="number" name="days" id="days"
                                       value="{{ old('days', 5) }}"
                                       min="1" max="30" required
                                       class="w-full px-4 py-3.5 bg-travo-mid/30 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:border-travo-green focus:ring-1 focus:ring-travo-green/40 transition-all duration-200 text-sm"
                                       placeholder="e.g. 5">
                                @error('days') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="budget" class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">
                                    Total Budget (INR) <span class="text-travo-green">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-travo-green font-bold text-sm select-none">&#8377;</span>
                                    <input type="number" name="budget" id="budget"
                                           value="{{ old('budget', 85000) }}"
                                           min="0" max="10000000" step="500" required
                                           class="w-full pl-9 pr-4 py-3.5 bg-travo-mid/30 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:border-travo-green focus:ring-1 focus:ring-travo-green/40 transition-all duration-200 text-sm"
                                           placeholder="e.g. 85000">
                                </div>
                                @error('budget') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Interests --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">
                                Your Interests <span class="text-gray-500 font-normal normal-case tracking-normal text-xs">(Select all that apply)</span>
                            </label>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                @foreach(['culture' => 'Culture', 'food' => 'Food', 'adventure' => 'Adventure', 'relaxation' => 'Relaxation', 'nightlife' => 'Nightlife', 'shopping' => 'Shopping', 'nature' => 'Nature', 'photography' => 'Photography', 'history' => 'History'] as $value => $interestLabel)
                                    <label class="flex items-center gap-3 px-4 py-3 rounded-xl border border-white/8 bg-travo-mid/20 cursor-pointer hover:border-travo-green/40 hover:bg-travo-green/10 transition-all duration-200 has-[:checked]:border-travo-green/50 has-[:checked]:bg-travo-green/10 group">
                                        <input type="checkbox" name="interests[]" value="{{ $value }}"
                                               {{ in_array($value, old('interests', [])) ? 'checked' : '' }}
                                               class="w-4 h-4 rounded text-travo-green bg-travo-mid/50 border-white/20 focus:ring-travo-green focus:ring-offset-0 flex-shrink-0">
                                        <span class="text-sm text-gray-300 group-hover:text-white transition-colors">{{ $interestLabel }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('interests') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        {{-- Info Box --}}
                        <div class="flex items-start gap-3 px-5 py-4 rounded-xl bg-travo-green/8 border border-travo-green/15">
                            <svg class="w-5 h-5 text-travo-green mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-sm text-gray-300 leading-relaxed">
                                We'll generate a day-by-day itinerary based on your destination, budget, and interests. You can save it to your profile for later.
                            </p>
                        </div>

                        {{-- Submit Buttons --}}
                        <div class="flex gap-3 pt-2">
                            <button type="submit"
                                    class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-travo-green hover:bg-travo-green-dark text-white font-bold text-sm rounded-xl transition-all duration-300 hover:shadow-[0_8px_30px_rgba(34,197,94,0.35)]">
                                Generate My Itinerary
                            </button>
                            <a href="{{ route('trips.index') }}"
                               class="px-6 py-3.5 rounded-xl text-sm font-medium text-gray-400 bg-white/5 border border-white/10 hover:bg-white/10 hover:text-white transition-all duration-200">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>

                <p class="text-center text-gray-500 text-xs mt-5">
                    Your trip data is private and saved securely to your account.
                </p>
            </div>

        </div>
    </div>

@endsection
