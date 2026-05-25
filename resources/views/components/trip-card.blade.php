{{-- ============================================================
    Trip Card Component
    Usage: @include('components.trip-card', ['trip' => $trip])
    ============================================================ --}}
@props(['trip'])

<div class="card group">
    <a href="{{ route('trips.show', $trip->id) }}" class="block">
        {{-- Destination Image --}}
        <div class="relative h-40 overflow-hidden">
            @if($trip->destination)
                <img src="{{ $trip->destination->primaryImage }}"
                     alt="{{ $trip->destination->name }}"
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                     loading="lazy">
            @else
                <div class="w-full h-full bg-gradient-to-br from-primary-400 to-ocean-500"></div>
            @endif
            <div class="absolute inset-0 gradient-overlay opacity-50"></div>

            {{-- Days Badge --}}
            <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm rounded-lg px-2.5 py-1 text-xs font-semibold text-primary-700">
                {{ $trip->days }} {{ Str::plural('day', $trip->days) }}
            </div>
        </div>

        {{-- Card Body --}}
        <div class="p-4">
            <h3 class="font-display font-bold text-gray-800 mb-1 group-hover:text-primary-700 transition-colors">
                {{ $trip->destination->name ?? 'Unknown Destination' }}
            </h3>
            <p class="text-sm text-gray-500 mb-3">
                {{ $trip->destination->country ?? '' }}
            </p>

            <div class="flex items-center justify-between text-sm">
                <span class="text-green-600 font-semibold">{{ $trip->formattedBudget }}</span>
                <span class="text-xs text-gray-400">{{ $trip->created_at?->diffForHumans() }}</span>
            </div>
        </div>
    </a>
</div>
