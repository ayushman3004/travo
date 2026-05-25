{{-- ============================================================
    Review Card Component
    Usage: @include('components.review-card', ['review' => $review])
    ============================================================ --}}
@props(['review'])

<div class="bg-white rounded-xl p-5 border border-gray-100 hover:border-primary-100 transition-colors duration-200">
    <div class="flex items-start justify-between">
        <div class="flex items-center space-x-3">
            {{-- User Avatar --}}
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-primary-400 to-ocean-500 flex items-center justify-center text-white text-sm font-semibold overflow-hidden flex-shrink-0">
                @if($review->user && $review->user->avatar)
                    <img src="{{ $review->user->avatar }}" alt="{{ $review->user->name }}" class="w-full h-full object-cover">
                @else
                    {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
                @endif
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-800">{{ $review->user->name ?? 'Anonymous' }}</p>
                <p class="text-xs text-gray-400">{{ $review->created_at?->diffForHumans() ?? 'Recently' }}</p>
            </div>
        </div>

        {{-- Star Rating --}}
        <div class="flex items-center space-x-1">
            @include('components.star-rating', ['rating' => $review->rating, 'size' => 'sm'])
        </div>
    </div>

    {{-- Comment --}}
    <p class="mt-3 text-sm text-gray-600 leading-relaxed">{{ $review->comment }}</p>

    {{-- Delete button (if owner) --}}
    @auth
        @if(auth()->id() == $review->user_id)
            <div class="mt-3 pt-3 border-t border-gray-50">
                <form method="POST" action="{{ route('reviews.destroy', $review->id) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="text-xs text-red-400 hover:text-red-600 transition-colors"
                            onclick="return confirm('Are you sure you want to delete this review?')">
                        Delete review
                    </button>
                </form>
            </div>
        @endif
    @endauth
</div>
