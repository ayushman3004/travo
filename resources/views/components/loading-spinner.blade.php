{{-- Loading Spinner Component --}}
@props(['size' => 'md', 'text' => ''])

@php
    $sizeClass = match($size) {
        'sm' => 'w-5 h-5',
        'md' => 'w-8 h-8',
        'lg' => 'w-12 h-12',
        default => 'w-8 h-8',
    };
@endphp

<div class="flex flex-col items-center justify-center py-8">
    <div class="{{ $sizeClass }} border-4 border-primary-200 border-t-primary-600 rounded-full animate-spin"></div>
    @if($text)
        <p class="mt-3 text-sm text-gray-500">{{ $text }}</p>
    @endif
</div>
