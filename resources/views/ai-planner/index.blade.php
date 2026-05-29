{{-- ============================================================
    AI Trip Planner — Multi-step form powered by Alpine.js
    ============================================================ --}}
@extends('layouts.app')

@section('title', 'AI Trip Planner')
@section('meta_description', 'Create your perfect personalized travel itinerary with our AI-powered trip planner. Tell us your preferences and get a custom holiday plan.')

@section('content')

    {{-- Hero Header --}}
    <section class="relative -mt-16 md:-mt-20 pt-28 md:pt-32 pb-12 md:pb-16 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-travo-darkest via-travo-dark to-travo-darker"></div>
        <div class="travo-clouds absolute inset-0"></div>
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <div class="w-16 h-16 rounded-2xl bg-travo-green/20 flex items-center justify-center mx-auto mb-5">
                <svg class="w-8 h-8 text-travo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
            </div>
            <h1 class="travo-heading mb-4">AI Trip Planner</h1>
            <p class="text-gray-400 text-sm md:text-base max-w-xl mx-auto">
                Tell us your dream vacation preferences and our AI will create a fully personalized itinerary — complete with activities, hotels, budget, and packing list.
            </p>
        </div>
    </section>

    {{-- Multi-Step Form --}}
    <section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 -mt-6 relative z-20"
             x-data="aiPlannerForm()">

        {{-- Progress Bar --}}
        <div class="mb-8">
            <div class="flex items-center justify-between mb-3">
                <template x-for="(label, i) in stepLabels" :key="i">
                    <div class="flex items-center gap-2 cursor-pointer" @click="if (i + 1 < step) goToStep(i + 1)">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300"
                             :class="step > i + 1 ? 'bg-travo-green text-white' : (step === i + 1 ? 'bg-travo-green/20 text-travo-green border-2 border-travo-green' : 'bg-travo-mid/30 text-gray-500 border border-white/10')">
                            <template x-if="step > i + 1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </template>
                            <template x-if="step <= i + 1">
                                <span x-text="i + 1"></span>
                            </template>
                        </div>
                        <span class="text-xs font-medium hidden sm:inline"
                              :class="step >= i + 1 ? 'text-white' : 'text-gray-500'"
                              x-text="label"></span>
                        <template x-if="i < 3">
                            <div class="hidden sm:block w-8 md:w-16 h-0.5 mx-1"
                                 :class="step > i + 1 ? 'bg-travo-green' : 'bg-white/10'"></div>
                        </template>
                    </div>
                </template>
            </div>
        </div>

        {{-- Form --}}
        <form action="{{ route('ai-planner.generate') }}" method="POST" @submit="submitForm" id="ai-planner-form">
            @csrf

            {{-- Step 1: Destination & Budget --}}
            <div x-show="step === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                <div class="bg-travo-darker/60 rounded-2xl p-6 md:p-8 border border-white/5 space-y-6">
                    <h2 class="text-xl font-display text-white mb-2">Where & When?</h2>
                    <p class="text-gray-500 text-sm mb-6">Tell us about your dream destination and budget.</p>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Destination *</label>
                            <input type="text" name="destination" x-model="form.destination" required
                                   placeholder="e.g. Bali, Paris, Tokyo, or 'Surprise me!'"
                                   class="form-input-dark">
                            @error('destination') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Budget (INR) *</label>
                                <select name="budget" x-model="form.budget" required class="form-input-dark">
                                    <option value="">Select budget</option>
                                    <option value="42750">Under ₹42,750</option>
                                    <option value="85500">₹42,750 - ₹85,500</option>
                                    <option value="171000">₹85,500 - ₹1,71,000</option>
                                    <option value="256500">₹1,71,000 - ₹2,56,500</option>
                                    <option value="427500">₹2,56,500 - ₹4,27,500</option>
                                    <option value="855000">₹4,27,500 - ₹8,55,000</option>
                                    <option value="1282500">₹8,55,000+</option>
                                </select>
                                @error('budget') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Travelers *</label>
                                <input type="number" name="travelers" x-model="form.travelers" min="1" max="20" required
                                       placeholder="2"
                                       class="form-input-dark">
                                @error('travelers') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Duration *</label>
                                <select name="duration" x-model="form.duration" required class="form-input-dark">
                                    <option value="">Select duration</option>
                                    <option value="3 days">3 Days</option>
                                    <option value="5 days">5 Days</option>
                                    <option value="7 days">7 Days (1 Week)</option>
                                    <option value="10 days">10 Days</option>
                                    <option value="14 days">14 Days (2 Weeks)</option>
                                    <option value="21 days">21 Days (3 Weeks)</option>
                                </select>
                                @error('duration') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Travel Month</label>
                                <select name="travel_month" x-model="form.travel_month" class="form-input-dark">
                                    <option value="flexible">Flexible</option>
                                    <option value="January">January</option>
                                    <option value="February">February</option>
                                    <option value="March">March</option>
                                    <option value="April">April</option>
                                    <option value="May">May</option>
                                    <option value="June">June</option>
                                    <option value="July">July</option>
                                    <option value="August">August</option>
                                    <option value="September">September</option>
                                    <option value="October">October</option>
                                    <option value="November">November</option>
                                    <option value="December">December</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Step 2: Travel Style & Interests --}}
            <div x-show="step === 2" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                <div class="bg-travo-darker/60 rounded-2xl p-6 md:p-8 border border-white/5 space-y-6">
                    <h2 class="text-xl font-display text-white mb-2">Your Travel Style</h2>
                    <p class="text-gray-500 text-sm mb-6">Help us understand how you like to travel.</p>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Travel Style *</label>
                            <select name="travel_style" x-model="form.travel_style" required class="form-input-dark">
                                <option value="">Select style</option>
                                <option value="relaxed">🧘 Relaxed & Leisure</option>
                                <option value="adventurous">🧗 Adventurous & Active</option>
                                <option value="cultural">🏛️ Cultural & Historical</option>
                                <option value="luxury">👑 Luxury & Premium</option>
                                <option value="budget">💰 Budget & Backpacking</option>
                                <option value="balanced">⚖️ Balanced Mix</option>
                                <option value="romantic">💕 Romantic & Honeymoon</option>
                                <option value="family">👨‍👩‍👧‍👦 Family-Friendly</option>
                            </select>
                            @error('travel_style') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Interests</label>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                @foreach(['Photography', 'History', 'Nature', 'Food & Wine', 'Shopping', 'Nightlife', 'Art & Museums', 'Architecture', 'Wildlife', 'Wellness & Spa', 'Water Sports', 'Hiking'] as $interest)
                                    <label class="flex items-center gap-2 px-3 py-2.5 rounded-lg bg-travo-mid/20 border border-white/5 cursor-pointer hover:border-travo-green/20 transition-all text-sm"
                                           :class="form.interests.includes('{{ $interest }}') ? 'border-travo-green/40 bg-travo-green/10' : ''">
                                        <input type="checkbox" name="interests[]" value="{{ $interest }}"
                                               x-model="form.interests"
                                               class="w-3.5 h-3.5 rounded text-travo-green bg-travo-mid/50 border-white/20 focus:ring-travo-green focus:ring-offset-0">
                                        <span class="text-gray-300 text-xs">{{ $interest }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Departure City</label>
                            <input type="text" name="departure_city" x-model="form.departure_city"
                                   placeholder="e.g. New York, London, Mumbai"
                                   class="form-input-dark">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Step 3: Preferences --}}
            <div x-show="step === 3" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                <div class="bg-travo-darker/60 rounded-2xl p-6 md:p-8 border border-white/5 space-y-6">
                    <h2 class="text-xl font-display text-white mb-2">Your Preferences</h2>
                    <p class="text-gray-500 text-sm mb-6">Fine-tune your experience.</p>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Food Preferences</label>
                            <select name="food_preferences" x-model="form.food_preferences" class="form-input-dark">
                                <option value="local cuisine">🍽️ Local Cuisine</option>
                                <option value="international">🌍 International</option>
                                <option value="vegetarian">🥗 Vegetarian</option>
                                <option value="vegan">🌱 Vegan</option>
                                <option value="halal">🕌 Halal</option>
                                <option value="street food">🍜 Street Food Focus</option>
                                <option value="fine dining">🥂 Fine Dining</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Hotel Type</label>
                            <select name="hotel_type" x-model="form.hotel_type" class="form-input-dark">
                                <option value="hostel">🏢 Hostel / Backpacker</option>
                                <option value="3-star hotel">🏨 3-Star Hotel</option>
                                <option value="4-star hotel">🏩 4-Star Hotel</option>
                                <option value="5-star resort">🏰 5-Star Resort</option>
                                <option value="boutique hotel">🎨 Boutique Hotel</option>
                                <option value="villa">🏡 Private Villa</option>
                                <option value="airbnb">🏠 Airbnb / Apartment</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Transportation</label>
                            <select name="transportation" x-model="form.transportation" class="form-input-dark">
                                <option value="mix">🚗 Mix of Public & Private</option>
                                <option value="public">🚌 Public Transport Only</option>
                                <option value="private">🚘 Private Car / Driver</option>
                                <option value="rental">🚙 Self-Drive Rental</option>
                                <option value="walking">🚶 Walking & Cycling</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Activities</label>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                @foreach(['Sightseeing', 'Beach', 'Trekking', 'Diving', 'Cooking Class', 'Nightlife', 'Shopping', 'Yoga & Meditation', 'Safari', 'City Tours', 'Boat Trips', 'Extreme Sports'] as $activity)
                                    <label class="flex items-center gap-2 px-3 py-2.5 rounded-lg bg-travo-mid/20 border border-white/5 cursor-pointer hover:border-travo-green/20 transition-all text-sm"
                                           :class="form.activities.includes('{{ $activity }}') ? 'border-travo-green/40 bg-travo-green/10' : ''">
                                        <input type="checkbox" name="activities[]" value="{{ $activity }}"
                                               x-model="form.activities"
                                               class="w-3.5 h-3.5 rounded text-travo-green bg-travo-mid/50 border-white/20 focus:ring-travo-green focus:ring-offset-0">
                                        <span class="text-gray-300 text-xs">{{ $activity }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Step 4: Review & Submit --}}
            <div x-show="step === 4" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                <div class="bg-travo-darker/60 rounded-2xl p-6 md:p-8 border border-white/5 space-y-6">
                    <h2 class="text-xl font-display text-white mb-2">Review Your Trip</h2>
                    <p class="text-gray-500 text-sm mb-6">Here's a summary of your preferences. Click "Generate" to create your AI-powered itinerary!</p>

                    <div class="space-y-3">
                        <div class="flex justify-between py-2.5 border-b border-white/5">
                            <span class="text-gray-500 text-sm">Destination</span>
                            <span class="text-white font-medium text-sm" x-text="form.destination || '—'"></span>
                        </div>
                        <div class="flex justify-between py-2.5 border-b border-white/5">
                            <span class="text-gray-500 text-sm">Budget</span>
                            <span class="text-travo-green font-medium text-sm" x-text="form.budget ? '₹' + Number(form.budget).toLocaleString('en-IN') : '—'"></span>
                        </div>
                        <div class="flex justify-between py-2.5 border-b border-white/5">
                            <span class="text-gray-500 text-sm">Travelers</span>
                            <span class="text-white font-medium text-sm" x-text="form.travelers || '—'"></span>
                        </div>
                        <div class="flex justify-between py-2.5 border-b border-white/5">
                            <span class="text-gray-500 text-sm">Duration</span>
                            <span class="text-white font-medium text-sm" x-text="form.duration || '—'"></span>
                        </div>
                        <div class="flex justify-between py-2.5 border-b border-white/5">
                            <span class="text-gray-500 text-sm">Travel Style</span>
                            <span class="text-white font-medium text-sm" x-text="form.travel_style || '—'"></span>
                        </div>
                        <div class="flex justify-between py-2.5 border-b border-white/5">
                            <span class="text-gray-500 text-sm">Hotel</span>
                            <span class="text-white font-medium text-sm" x-text="form.hotel_type || '—'"></span>
                        </div>
                        <div class="py-2.5 border-b border-white/5" x-show="form.interests.length > 0">
                            <span class="text-gray-500 text-sm block mb-2">Interests</span>
                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="interest in form.interests" :key="interest">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-medium bg-travo-green/10 text-travo-green border border-travo-green/20" x-text="interest"></span>
                                </template>
                            </div>
                        </div>
                        <div class="py-2.5" x-show="form.activities.length > 0">
                            <span class="text-gray-500 text-sm block mb-2">Activities</span>
                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="activity in form.activities" :key="activity">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-medium bg-ocean-500/10 text-ocean-300 border border-ocean-500/20" x-text="activity"></span>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Navigation Buttons --}}
            <div class="flex justify-between mt-6">
                <button type="button" x-show="step > 1" @click="prevStep()"
                        class="px-6 py-2.5 rounded-lg text-sm font-medium text-gray-400 bg-travo-mid/30 border border-white/5 hover:bg-travo-mid/50 hover:text-white transition-all">
                    ← Back
                </button>
                <div x-show="step === 1"></div>

                <button type="button" x-show="step < 4" @click="nextStep()"
                        class="btn-travo px-8 py-2.5 text-sm">
                    Next →
                </button>
                <button type="submit" x-show="step === 4" :disabled="loading"
                        class="btn-travo px-8 py-2.5 text-sm flex items-center gap-2">
                    <template x-if="loading">
                        <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    </template>
                    <span x-text="loading ? 'Generating...' : '✨ Generate My Trip'"></span>
                </button>
            </div>
        </form>

        {{-- Loading Overlay --}}
        <div x-show="loading" x-transition
             class="fixed inset-0 bg-travo-darkest/90 backdrop-blur-sm z-50 flex items-center justify-center">
            <div class="text-center">
                <div class="w-16 h-16 border-4 border-travo-green/20 border-t-travo-green rounded-full animate-spin mx-auto mb-6"></div>
                <h3 class="text-white text-xl font-display mb-2">Creating Your Dream Trip...</h3>
                <p class="text-gray-400 text-sm">Our AI is crafting a personalized itinerary just for you.</p>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
function aiPlannerForm() {
    return {
        step: 1,
        loading: false,
        stepLabels: ['Destination', 'Style', 'Preferences', 'Review'],
        form: {
            destination: '{{ old("destination", "") }}',
            budget: '{{ old("budget", "") }}',
            travelers: '{{ old("travelers", "2") }}',
            duration: '{{ old("duration", "") }}',
            travel_month: '{{ old("travel_month", "flexible") }}',
            travel_style: '{{ old("travel_style", "") }}',
            interests: [],
            departure_city: '{{ old("departure_city", "") }}',
            food_preferences: '{{ old("food_preferences", "local cuisine") }}',
            hotel_type: '{{ old("hotel_type", "4-star hotel") }}',
            transportation: '{{ old("transportation", "mix") }}',
            activities: [],
        },
        nextStep() {
            if (this.step === 1 && (!this.form.destination || !this.form.budget || !this.form.duration)) {
                return;
            }
            if (this.step === 2 && !this.form.travel_style) {
                return;
            }
            if (this.step < 4) this.step++;
        },
        prevStep() {
            if (this.step > 1) this.step--;
        },
        goToStep(s) {
            this.step = s;
        },
        submitForm() {
            this.loading = true;
        }
    };
}
</script>
@endpush
