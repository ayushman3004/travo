{{-- ============================================================
    Trip Creation Form — Plan a new trip
    ============================================================ --}}
@extends('layouts.app')

@section('title', 'Plan a Trip')

@section('content')

    <section class="bg-gradient-to-br from-primary-950 to-ocean-900 py-12 -mt-16 md:-mt-20 pt-28 md:pt-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl md:text-4xl font-display font-bold text-white mb-3">Plan Your Trip 🗺️</h1>
            <p class="text-primary-200 max-w-xl mx-auto">
                Choose a destination, set your budget and days, and we'll create a personalized itinerary for you!
            </p>
        </div>
    </section>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-14">
        <div class="bg-white rounded-2xl shadow-card p-6 md:p-8 border border-gray-100">
            <form method="POST" action="{{ route('trips.store') }}" class="space-y-6">
                @csrf

                {{-- Destination Select --}}
                <div>
                    <label for="destination_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        Choose Destination <span class="text-red-400">*</span>
                    </label>
                    <select name="destination_id" id="destination_id" class="form-input-styled" required>
                        <option value="">Select a destination...</option>
                        @foreach($destinations as $dest)
                            <option value="{{ $dest->id }}"
                                    {{ old('destination_id', request('destination')) === (string)$dest->id ? 'selected' : '' }}>
                                {{ $dest->name }} — {{ $dest->country }} ({{ $dest->category }})
                            </option>
                        @endforeach
                    </select>
                    @error('destination_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Days & Budget Row --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="days" class="block text-sm font-semibold text-gray-700 mb-2">
                            Number of Days <span class="text-red-400">*</span>
                        </label>
                        <input type="number" name="days" id="days"
                               value="{{ old('days', 5) }}"
                               min="1" max="30" required
                               class="form-input-styled"
                               placeholder="e.g. 5">
                        @error('days') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="budget" class="block text-sm font-semibold text-gray-700 mb-2">
                            Total Budget (USD) <span class="text-red-400">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">$</span>
                            <input type="number" name="budget" id="budget"
                                   value="{{ old('budget', 1000) }}"
                                   min="0" max="100000" step="50" required
                                   class="form-input-styled pl-8"
                                   placeholder="e.g. 1000">
                        </div>
                        @error('budget') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Interests --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        Your Interests <span class="text-gray-400 font-normal">(Select all that apply)</span>
                    </label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach(['culture' => '🏛️ Culture', 'food' => '🍜 Food', 'adventure' => '🧗 Adventure', 'relaxation' => '🧘 Relaxation', 'nightlife' => '🎉 Nightlife', 'shopping' => '🛍️ Shopping', 'nature' => '🌿 Nature', 'photography' => '📸 Photography', 'history' => '📜 History'] as $value => $label)
                            <label class="flex items-center px-3 py-2.5 rounded-xl border border-gray-200 cursor-pointer hover:border-primary-300 hover:bg-primary-50 transition-all duration-200 has-[:checked]:border-primary-500 has-[:checked]:bg-primary-50">
                                <input type="checkbox" name="interests[]" value="{{ $value }}"
                                       {{ in_array($value, old('interests', [])) ? 'checked' : '' }}
                                       class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                                <span class="ml-2 text-sm text-gray-600">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('interests') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Info Box --}}
                <div class="bg-primary-50 rounded-xl p-4 flex items-start space-x-3">
                    <svg class="w-5 h-5 text-primary-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <p class="text-sm text-primary-700">
                        We'll generate a day-by-day itinerary based on your destination, budget, and interests. You can save it to your profile for later!
                    </p>
                </div>

                {{-- Submit --}}
                <div class="flex gap-3">
                    <button type="submit" class="btn-primary flex-1">
                        🚀 Generate My Itinerary
                    </button>
                    <a href="{{ route('trips.index') }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

@endsection
