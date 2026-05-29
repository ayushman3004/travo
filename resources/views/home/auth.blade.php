{{-- Hero Section for Logged-in Users --}}
<section class="relative min-h-[60vh] flex items-center justify-center overflow-hidden -mt-16 md:-mt-20 pt-28 md:pt-36 pb-12">
    <div class="absolute inset-0">
        {{-- Different immersive background image for authenticated users --}}
        <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=1920&q=85"
             alt="Scenic travel background"
             class="absolute inset-0 w-full h-full object-cover"
             style="object-position: center 50%;">
        <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-travo-dark/50 to-travo-dark"></div>
    </div>

    <div class="relative z-10 max-w-5xl mx-auto px-4 text-center">
        {{-- Profile Avatar / Initials --}}
        <div class="w-20 h-20 rounded-full border-4 border-travo-green/30 bg-travo-darker/80 flex items-center justify-center mx-auto mb-4 shadow-xl overflow-hidden">
            @if(auth()->user()->avatar)
                <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
            @else
                <span class="text-white text-2xl font-bold font-display">{{ substr(auth()->user()->name, 0, 1) }}</span>
            @endif
        </div>

        <h1 class="text-3xl md:text-5xl font-display font-bold text-white mb-2 tracking-wide">
            Welcome back, {{ auth()->user()->name }}
        </h1>
        <p class="text-gray-300 text-sm md:text-base max-w-md mx-auto mb-8 font-medium">
            Where will your curiosity and wanderlust take you today?
        </p>

        {{-- Dynamic Stats Block --}}
        <div class="grid grid-cols-3 gap-3 max-w-md mx-auto bg-travo-darker/60 backdrop-blur-md rounded-2xl p-4 border border-white/5 shadow-2xl">
            <div class="text-center">
                <span class="block text-xl md:text-2xl font-bold text-white">{{ $plannedTripsCount }}</span>
                <span class="text-[10px] text-gray-400 uppercase font-medium tracking-wider">Planned Trips</span>
            </div>
            <div class="text-center border-x border-white/10">
                <span class="block text-xl md:text-2xl font-bold text-travo-green">{{ $savedPlacesCount }}</span>
                <span class="text-[10px] text-gray-400 uppercase font-medium tracking-wider">Saved Places</span>
            </div>
            <div class="text-center">
                <span class="block text-xl md:text-2xl font-bold text-white">{{ $reviewsCount }}</span>
                <span class="text-[10px] text-gray-400 uppercase font-medium tracking-wider">My Reviews</span>
            </div>
        </div>
    </div>
</section>

{{-- Action Launchpad Section --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 relative z-20 -mt-10">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Card 1: AI Planner --}}
        <div class="bg-gradient-to-br from-travo-darker/80 to-travo-dark/95 border border-travo-green/20 rounded-2xl p-6 backdrop-blur-md hover:border-travo-green/50 transition-all duration-300 shadow-xl group relative overflow-hidden flex flex-col justify-between">
            <div class="absolute -right-8 -top-8 w-24 h-24 bg-travo-green/10 rounded-full blur-xl group-hover:bg-travo-green/20 transition-all"></div>
            <div>
                <div class="w-12 h-12 rounded-xl bg-travo-green/20 flex items-center justify-center mb-5 text-travo-green">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="text-white font-bold text-lg mb-2">AI Travel Planner</h3>
                <p class="text-gray-400 text-xs leading-relaxed mb-6 font-medium">
                    Enter your preferences and let our Google Gemini AI model generate a completely customized day-by-day travel itinerary with hotels, food, and activities.
                </p>
            </div>
            <a href="{{ route('ai-planner.index') }}" class="btn-travo text-center py-2.5 text-xs w-full font-bold">
                Launch AI Travel Planner
            </a>
        </div>

        {{-- Card 2: Manual Trip Planner --}}
        <div class="bg-gradient-to-br from-travo-darker/80 to-travo-dark/95 border border-white/5 rounded-2xl p-6 backdrop-blur-md hover:border-white/10 transition-all duration-300 shadow-xl group relative overflow-hidden flex flex-col justify-between">
            <div class="absolute -right-8 -top-8 w-24 h-24 bg-sky-500/10 rounded-full blur-xl group-hover:bg-sky-500/20 transition-all"></div>
            <div>
                <div class="w-12 h-12 rounded-xl bg-sky-500/20 flex items-center justify-center mb-5 text-sky-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                </div>
                <h3 class="text-white font-bold text-lg mb-2">My Trips</h3>
                <p class="text-gray-400 text-xs leading-relaxed mb-6 font-medium">
                    Create manual trip structures, select preset destinations, and customize dates and budgets. Keep all your travel ideas structured in one place.
                </p>
            </div>
            <a href="{{ route('trips.index') }}" class="px-4 py-2.5 bg-travo-mid/30 text-white border border-white/10 text-center hover:bg-travo-mid/50 rounded-lg transition-all text-xs w-full font-bold">
                View My Trips
            </a>
        </div>

        {{-- Card 3: Holiday Packages --}}
        <div class="bg-gradient-to-br from-travo-darker/80 to-travo-dark/95 border border-white/5 rounded-2xl p-6 backdrop-blur-md hover:border-white/10 transition-all duration-300 shadow-xl group relative overflow-hidden flex flex-col justify-between">
            <div class="absolute -right-8 -top-8 w-24 h-24 bg-amber-500/10 rounded-full blur-xl group-hover:bg-amber-500/20 transition-all"></div>
            <div>
                <div class="w-12 h-12 rounded-xl bg-amber-500/20 flex items-center justify-center mb-5 text-amber-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"/></svg>
                </div>
                <h3 class="text-white font-bold text-lg mb-2">Holiday Packages</h3>
                <p class="text-gray-400 text-xs leading-relaxed mb-6 font-medium">
                    Browse hand-picked featured vacation packages. Check out ratings, itineraries, active bookings, and travel discounts.
                </p>
            </div>
            <a href="{{ route('packages.index') }}" class="px-4 py-2.5 bg-travo-mid/30 text-white border border-white/10 text-center hover:bg-travo-mid/50 rounded-lg transition-all text-xs w-full font-bold">
                Explore Packages
            </a>
        </div>
    </div>
</section>

{{-- Recent Travel Plans --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Left 2 Columns: Trips list --}}
        <div class="lg:col-span-2 space-y-10">
            {{-- AI Trips --}}
            <div>
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-white font-bold text-lg flex items-center gap-2">
                        <svg class="w-5 h-5 text-travo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Recent AI Itineraries
                    </h3>
                    @if($recentAiTrips->count() > 0)
                        <span class="text-xs text-travo-green font-semibold">Gemini Powered</span>
                    @endif
                </div>

                @if($recentAiTrips->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($recentAiTrips as $aiTrip)
                            <div class="bg-travo-darker/50 border border-white/5 rounded-xl p-5 hover:border-travo-green/30 transition-all flex flex-col justify-between shadow-lg">
                                <div>
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="text-white font-bold text-sm truncate max-w-[180px]">{{ $aiTrip->destination }}</h4>
                                        <span class="px-2 py-0.5 rounded bg-travo-green/10 text-travo-green text-[9px] font-bold">AI Plan</span>
                                    </div>
                                    <p class="text-gray-400 text-xs mb-3">{{ $aiTrip->duration }} · {{ $aiTrip->preferences['travel_style'] ?? 'Balanced' }} style</p>
                                    @if(isset($aiTrip->result['overview']))
                                        <p class="text-gray-500 text-[11px] line-clamp-2 leading-relaxed mb-4 font-medium">{{ $aiTrip->result['overview'] }}</p>
                                    @endif
                                </div>
                                <a href="{{ route('ai-planner.result', $aiTrip->id) }}" class="text-xs text-travo-green font-bold hover:underline flex items-center gap-1">
                                    View Full Itinerary →
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-travo-darker/40 border border-dashed border-white/10 rounded-xl p-8 text-center shadow-lg">
                        <div class="w-12 h-12 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center mx-auto mb-3 text-travo-green">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h4 class="text-white font-medium text-sm mb-1">No AI trips generated yet</h4>
                        <p class="text-gray-500 text-xs mb-4">Let our AI build your dream plan in seconds.</p>
                        <a href="{{ route('ai-planner.index') }}" class="text-xs text-travo-green hover:underline font-bold">Generate with AI</a>
                    </div>
                @endif
            </div>

            {{-- Manual Trips --}}
            <div>
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-white font-bold text-lg flex items-center gap-2">
                        <svg class="w-5 h-5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        Your Saved Custom Trips
                    </h3>
                    <a href="{{ route('trips.index') }}" class="text-xs text-travo-green hover:underline font-semibold">View All</a>
                </div>

                @if($recentManualTrips->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($recentManualTrips as $trip)
                            <div class="bg-travo-darker/50 border border-white/5 rounded-xl p-5 hover:border-sky-500/30 transition-all flex flex-col justify-between shadow-lg">
                                <div>
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="text-white font-bold text-sm truncate max-w-[180px]">{{ $trip->destination->name ?? 'Custom Destination' }}</h4>
                                        <span class="px-2 py-0.5 rounded bg-sky-500/10 text-sky-400 text-[9px] font-bold">Custom</span>
                                    </div>
                                    <p class="text-gray-400 text-xs mb-3">{{ $trip->days }} days · {{ $trip->formattedBudget }}</p>
                                </div>
                                <a href="{{ route('trips.show', $trip->id) }}" class="text-xs text-sky-400 font-bold hover:underline flex items-center gap-1">
                                    View Details →
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-travo-darker/40 border border-dashed border-white/10 rounded-xl p-8 text-center shadow-lg">
                        <div class="w-12 h-12 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center mx-auto mb-3 text-sky-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                            </svg>
                        </div>
                        <h4 class="text-white font-medium text-sm mb-1">No custom trips planned yet</h4>
                        <p class="text-gray-500 text-xs mb-4">Start mapping out your next vacation manually.</p>
                        <a href="{{ route('trips.create') }}" class="text-xs text-sky-400 hover:underline font-bold">Plan Manually</a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Right Column: Interactive weather search widget --}}
        <div>
            <div class="bg-gradient-to-br from-travo-darker/60 to-travo-dark/95 border border-white/5 rounded-2xl p-6 shadow-xl relative"
                 x-data="interactiveWeatherWidget()">
                <h3 class="text-white font-bold text-base mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-travo-green flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m12.728 12.728l.707.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                    </svg>
                    Destination Weather Finder
                </h3>
                <p class="text-gray-400 text-xs leading-relaxed mb-4 font-medium">
                    Search any destination to instantly get real-time temperature, humidity, and weather conditions.
                </p>

                <div class="space-y-4">
                    {{-- Search Input and Button --}}
                    <div class="flex gap-2">
                        <div class="relative flex-1">
                            <input type="text"
                                   x-model="searchQuery"
                                   @keydown.enter.prevent="getWeather()"
                                   placeholder="Enter destination (e.g. Cancún, Tokyo...)"
                                   class="w-full px-3.5 py-2 bg-white/5 hover:bg-white/10 focus:bg-white/10 border border-white/10 focus:border-travo-green text-white rounded-xl text-xs focus:ring-0 focus:outline-none transition-all placeholder-gray-500">
                        </div>
                        <button type="button"
                                @click="getWeather()"
                                class="px-4 py-2 bg-travo-green hover:bg-travo-green-dark text-white font-bold text-xs rounded-xl transition-all duration-300">
                            Search
                        </button>
                    </div>

                    {{-- Weather View States --}}
                    <div class="pt-2">
                        {{-- Loading State --}}
                        <div x-show="loading" class="flex flex-col items-center py-4">
                            <div class="animate-spin w-6 h-6 border-2 border-travo-green/20 border-t-travo-green rounded-full"></div>
                            <span class="text-[10px] text-gray-500 mt-2">Fetching weather data...</span>
                        </div>

                        {{-- Data State --}}
                        <div x-show="data" class="bg-white/5 border border-white/5 rounded-xl p-4 text-center" x-transition>
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-xs font-bold text-white uppercase tracking-wider" x-text="data.city"></span>
                                <span class="px-2 py-0.5 rounded bg-travo-green/10 text-travo-green text-[9px] font-bold" x-text="data.description"></span>
                            </div>
                            <div class="flex items-center justify-center gap-2 mb-2">
                                <span class="text-3xl font-display font-bold text-white" x-text="data.temperature + '°C'"></span>
                                <img :src="data.icon_url" class="w-12 h-12" alt="icon">
                            </div>
                            <div class="grid grid-cols-3 gap-1 mt-4 pt-3 border-t border-white/5 text-[9px] text-gray-500">
                                <div>
                                    <span class="block">Feels Like</span>
                                    <span class="text-white font-medium" x-text="data.feels_like + '°C'"></span>
                                </div>
                                <div>
                                    <span class="block">Humidity</span>
                                    <span class="text-white font-medium" x-text="data.humidity + '%'"></span>
                                </div>
                                <div>
                                    <span class="block">Wind</span>
                                    <span class="text-white font-medium" x-text="data.wind_speed + ' m/s'"></span>
                                </div>
                            </div>
                        </div>

                        {{-- Error State --}}
                        <div x-show="error" class="bg-red-500/5 border border-red-500/10 rounded-xl p-4 text-center text-xs text-red-400" x-transition>
                            ⚠️ <span x-text="error"></span>
                        </div>

                        {{-- Placeholder state --}}
                        <div x-show="!loading && !data && !error" class="text-center py-6 text-gray-600 text-xs font-medium">
                            Choose a destination above to see weather details.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Curated Travel Packages for Logged In User --}}
@if(isset($featuredPackages) && $featuredPackages->count() > 0)
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 border-t border-white/5">
        <div class="flex items-center justify-between mb-8">
            <h3 class="text-white font-bold text-lg flex items-center gap-2">
                <svg class="w-5 h-5 text-gold-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                Recommended Packages For You
            </h3>
            <a href="{{ route('packages.index') }}" class="text-xs text-travo-green font-semibold hover:underline">View All</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredPackages as $package)
                @include('components.package-card', ['package' => $package])
            @endforeach
        </div>
    </section>
@endif

@push('scripts')
<script>
function interactiveWeatherWidget() {
    return {
        searchQuery: '',
        loading: false,
        data: null,
        error: null,
        async getWeather() {
            const query = this.searchQuery.trim();
            if (!query) {
                this.data = null;
                this.error = null;
                return;
            }
            this.loading = true;
            this.data = null;
            this.error = null;
 
            try {
                const response = await fetch(`/api/weather/search/${encodeURIComponent(query)}`);
                const result = await response.json();
 
                if (response.ok && result.available !== false) {
                    this.data = result;
                } else {
                    this.error = result.description || 'Failed to fetch weather data for this location.';
                }
            } catch (err) {
                this.error = 'Unable to connect to the weather service.';
            } finally {
                this.loading = false;
            }
        }
    };
}
</script>
@endpush
