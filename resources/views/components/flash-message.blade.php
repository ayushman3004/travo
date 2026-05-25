{{-- ============================================================
    Flash Message Component — Auto-dismissing notifications
    ============================================================ --}}

@foreach(['success', 'error', 'info', 'warning'] as $type)
    @if(session($type))
        @php
            $bgColors = [
                'success' => 'bg-emerald-50 border-emerald-300 text-emerald-800',
                'error'   => 'bg-red-50 border-red-300 text-red-800',
                'info'    => 'bg-blue-50 border-blue-300 text-blue-800',
                'warning' => 'bg-amber-50 border-amber-300 text-amber-800',
            ];
            $iconColors = [
                'success' => 'text-emerald-500',
                'error'   => 'text-red-500',
                'info'    => 'text-blue-500',
                'warning' => 'text-amber-500',
            ];
        @endphp

        <div x-data="flashMessage"
             x-show="show"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             class="fixed top-20 md:top-24 left-1/2 -translate-x-1/2 z-50 w-full max-w-md px-4">
            <div class="flex items-center p-4 rounded-xl border shadow-lg {{ $bgColors[$type] }}">
                {{-- Icon --}}
                <div class="flex-shrink-0 mr-3">
                    @if($type === 'success')
                        <svg class="w-5 h-5 {{ $iconColors[$type] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    @elseif($type === 'error')
                        <svg class="w-5 h-5 {{ $iconColors[$type] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    @elseif($type === 'info')
                        <svg class="w-5 h-5 {{ $iconColors[$type] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    @else
                        <svg class="w-5 h-5 {{ $iconColors[$type] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" /></svg>
                    @endif
                </div>

                {{-- Message --}}
                <p class="text-sm font-medium flex-1">{{ session($type) }}</p>

                {{-- Close --}}
                <button @click="show = false" class="ml-3 flex-shrink-0 opacity-50 hover:opacity-100 transition-opacity">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        </div>
    @endif
@endforeach
