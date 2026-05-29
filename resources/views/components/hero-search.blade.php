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


    </div>

    {{-- Bottom gradient fade into dark body --}}
    <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-travo-dark via-travo-dark/60 to-transparent"></div>
</section>
