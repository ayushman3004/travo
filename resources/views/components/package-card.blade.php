{{-- ============================================================
    Package Card Component — Reusable holiday package card
    Usage: @include('components.package-card', ['package' => $package])
    ============================================================ --}}
@props(['package'])

<div class="group relative bg-travo-darker/60 backdrop-blur-sm rounded-2xl overflow-hidden border border-white/5 hover:border-travo-green/20 transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-travo-green/5">
    {{-- Image Section --}}
    <div class="relative h-52 overflow-hidden">
        <img src="{{ $package->imageUrl }}"
             alt="{{ $package->title }}"
             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
             loading="lazy">
        <div class="absolute inset-0 bg-gradient-to-t from-travo-darkest/80 via-transparent to-transparent"></div>

        {{-- Category Badge --}}
        <div class="absolute top-3 left-3">
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-travo-green/90 text-white backdrop-blur-sm">
                {{ $package->category }}
            </span>
        </div>

        {{-- Featured Ribbon --}}
        @if($package->featured)
            <div class="absolute top-3 right-3">
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-gold-400/90 text-gray-900 backdrop-blur-sm flex items-center gap-1">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    Featured
                </span>
            </div>
        @endif

        {{-- Price Tag --}}
        <div class="absolute bottom-3 right-3">
            <span class="px-3 py-1.5 rounded-xl text-sm font-bold text-white bg-travo-darkest/70 backdrop-blur-md border border-white/10">
                {{ $package->formattedPrice }}
            </span>
        </div>
    </div>

    {{-- Content Section --}}
    <div class="p-5">
        {{-- Title & Destination --}}
        <h3 class="text-white font-bold text-lg mb-1 group-hover:text-travo-green transition-colors line-clamp-1">
            {{ $package->title }}
        </h3>
        <div class="flex items-center text-gray-400 text-xs mb-3 gap-1">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            {{ $package->destination }}, {{ $package->country }}
        </div>

        {{-- Duration & Rating --}}
        <div class="flex items-center justify-between mb-4">
            <span class="text-gray-400 text-xs flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ $package->duration }}
            </span>
            <span class="flex items-center gap-1 text-xs">
                <svg class="w-3.5 h-3.5 text-gold-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <span class="text-white font-semibold">{{ number_format($package->rating, 1) }}</span>
            </span>
        </div>

        {{-- Sub-destinations tags --}}
        @if($package->sub_destinations)
            <div class="flex flex-wrap gap-1 mb-3">
                @foreach($package->sub_destinations as $sub)
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-950/40 text-emerald-300 border border-emerald-500/20">📍 {{ $sub }}</span>
                @endforeach
            </div>
        @endif

        {{-- Inclusions Preview --}}
        @if($package->inclusions)
            <div class="flex flex-wrap gap-1.5 mb-4">
                @foreach(array_slice($package->inclusions, 0, 3) as $item)
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-medium bg-travo-mid/50 text-gray-300 border border-white/5">{{ $item }}</span>
                @endforeach
                @if(count($package->inclusions) > 3)
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-medium bg-travo-green/10 text-travo-green border border-travo-green/20">+{{ count($package->inclusions) - 3 }} more</span>
                @endif
            </div>
        @endif

        {{-- View Details Button --}}
        <a href="{{ route('packages.show', $package->id) }}"
           class="block w-full text-center py-2.5 rounded-xl text-sm font-bold text-white bg-travo-green/10 border border-travo-green/20 hover:bg-travo-green hover:border-travo-green transition-all duration-300">
            View Details
        </a>
    </div>
</div>
