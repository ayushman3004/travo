{{-- ============================================================
    Category Badge Component
    Usage: @include('components.category-badge', ['category' => 'Beach'])
    ============================================================ --}}
@props(['category'])

@php
    $colorMap = [
        'Beach'     => 'bg-cyan-100 text-cyan-700',
        'Mountain'  => 'bg-emerald-100 text-emerald-700',
        'City'      => 'bg-violet-100 text-violet-700',
        'Cultural'  => 'bg-amber-100 text-amber-700',
        'Adventure' => 'bg-red-100 text-red-700',
        'Island'    => 'bg-teal-100 text-teal-700',
    ];
    $colors = $colorMap[$category] ?? 'bg-gray-100 text-gray-700';
@endphp

<span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full {{ $colors }}">
    {{ $category }}
</span>
