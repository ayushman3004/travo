{{-- ============================================================
    Hero Search Component — TRAVO Style
    Aerial tropical resort with "TRAVEL AND EXPLORE" heading
    and check-in/check-out search bar
    Usage: @include('components.hero-search')
    ============================================================ --}}
<section class="relative min-h-[90vh] flex items-center justify-center overflow-hidden -mt-16 md:-mt-20">
    {{-- Background Image — Aerial tropical resort view --}}
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1920&q=85"
             alt="Aerial view of tropical resort"
             class="absolute inset-0 w-full h-full object-cover"
             style="object-position: center 40%;">

        {{-- Subtle dark overlay for text readability --}}
        <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-transparent to-travo-dark/90"></div>
    </div>

    {{-- Content --}}
    <div class="relative z-10 max-w-5xl mx-auto px-4 text-center">
        {{-- Heading --}}
        <h1 class="text-5xl md:text-6xl lg:text-8xl font-display font-bold text-white mb-12 animate-fade-in-up tracking-[0.15em] uppercase leading-tight drop-shadow-[0_4px_30px_rgba(0,0,0,0.5)]">
            TRAVEL AND EXPLORE
        </h1>

        {{-- Search Bar — TRAVO style with check-in/check-out --}}
        <div class="animate-fade-in-up" style="animation-delay: 0.3s">
            <form action="{{ route('destinations.index') }}" method="GET"
                  class="flex flex-col md:flex-row items-stretch bg-white/90 backdrop-blur-xl rounded-xl overflow-hidden shadow-2xl max-w-3xl mx-auto transition-all duration-500 hover:shadow-[0_20px_60px_rgba(0,0,0,0.3)]"
                  id="hero-search-form">

                {{-- Where You Want to Go --}}
                <div class="flex-1 px-5 py-4 border-b md:border-b-0 md:border-r border-gray-200/60">
                    <label class="block text-xs font-bold text-gray-800 mb-1 text-left">Where You Want to go</label>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-gray-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" name="search" placeholder="Search your Location"
                               class="w-full text-gray-600 placeholder-gray-400 bg-transparent border-none focus:ring-0 focus:outline-none text-sm"
                               id="hero-search-input">
                    </div>
                </div>

                {{-- Check-in --}}
                <div class="flex-shrink-0 px-5 py-4 border-b md:border-b-0 md:border-r border-gray-200/60">
                    <label class="block text-xs font-bold text-gray-800 mb-1 text-left">Check-in</label>
                    <input type="date" name="check_in"
                           class="text-gray-500 bg-transparent border-none focus:ring-0 focus:outline-none text-sm w-full cursor-pointer"
                           id="hero-checkin-input">
                </div>

                {{-- Check-out --}}
                <div class="flex-shrink-0 px-5 py-4 border-b md:border-b-0 md:border-r border-gray-200/60">
                    <label class="block text-xs font-bold text-gray-800 mb-1 text-left">Check-out</label>
                    <input type="date" name="check_out"
                           class="text-gray-500 bg-transparent border-none focus:ring-0 focus:outline-none text-sm w-full cursor-pointer"
                           id="hero-checkout-input">
                </div>

                {{-- Explore Now Button --}}
                <div class="flex items-center p-2">
                    <button type="submit"
                            class="w-full md:w-auto px-8 py-3.5 bg-travo-green hover:bg-travo-green-dark text-white font-bold text-sm rounded-lg transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg whitespace-nowrap"
                            id="hero-search-button">
                        Explore Now
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Bottom gradient fade into dark body --}}
    <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-travo-dark via-travo-dark/60 to-transparent"></div>
</section>
