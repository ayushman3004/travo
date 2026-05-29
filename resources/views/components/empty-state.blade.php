{{-- ============================================================
    Empty State Component
    Usage: @include('components.empty-state', ['icon' => '...', 'title' => '...', 'description' => '...', 'actionUrl' => '...', 'actionText' => '...'])
    ============================================================ --}}
@props(['icon' => null, 'title' => 'Nothing here yet', 'description' => '', 'actionUrl' => null, 'actionText' => null, 'glass' => false])

<div class="flex flex-col items-center justify-center py-16 px-4 text-center {{ $glass ? 'rounded-3xl border border-white/10 p-8 shadow-lg' : '' }}"
     style="{{ $glass ? 'background: rgba(21, 34, 46, 0.4); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);' : '' }}">
    {{-- Icon --}}
    <div class="w-20 h-20 rounded-2xl {{ $glass ? 'bg-white/5 border border-white/10 text-travo-green' : 'bg-gray-100 text-gray-300' }} flex items-center justify-center mb-5">
        @if($icon)
            <span class="text-4xl">{{ $icon }}</span>
        @else
            <svg class="w-10 h-10 {{ $glass ? 'text-travo-green' : 'text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
            </svg>
        @endif
    </div>

    {{-- Title --}}
    <h3 class="text-lg font-display font-semibold {{ $glass ? 'text-white' : 'text-gray-700' }} mb-2">{{ $title }}</h3>

    {{-- Description --}}
    @if($description)
        <p class="text-sm {{ $glass ? 'text-gray-300' : 'text-gray-400' }} max-w-sm mb-6">{{ $description }}</p>
    @endif

    {{-- Action Button --}}
    @if($actionUrl && $actionText)
        <a href="{{ $actionUrl }}" class="{{ $glass ? 'inline-flex items-center justify-center gap-2 px-6 py-3 bg-travo-green hover:bg-travo-green-dark text-white font-bold text-sm rounded-xl transition-all duration-300 hover:shadow-[0_8px_30px_rgba(34,197,94,0.35)]' : 'btn-primary' }}">
            {{ $actionText }}
        </a>
    @endif
</div>
