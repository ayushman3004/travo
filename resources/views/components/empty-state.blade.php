{{-- ============================================================
    Empty State Component
    Usage: @include('components.empty-state', ['icon' => '...', 'title' => '...', 'description' => '...', 'actionUrl' => '...', 'actionText' => '...'])
    ============================================================ --}}
@props(['icon' => null, 'title' => 'Nothing here yet', 'description' => '', 'actionUrl' => null, 'actionText' => null])

<div class="flex flex-col items-center justify-center py-16 px-4 text-center">
    {{-- Icon --}}
    <div class="w-20 h-20 rounded-2xl bg-gray-100 flex items-center justify-center mb-5">
        @if($icon)
            <span class="text-4xl">{{ $icon }}</span>
        @else
            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
            </svg>
        @endif
    </div>

    {{-- Title --}}
    <h3 class="text-lg font-display font-semibold text-gray-700 mb-2">{{ $title }}</h3>

    {{-- Description --}}
    @if($description)
        <p class="text-sm text-gray-400 max-w-sm mb-6">{{ $description }}</p>
    @endif

    {{-- Action Button --}}
    @if($actionUrl && $actionText)
        <a href="{{ $actionUrl }}" class="btn-primary">{{ $actionText }}</a>
    @endif
</div>
