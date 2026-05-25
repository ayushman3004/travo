<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Destination;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;

/**
 * ReviewController — handles destination reviews and ratings.
 */
class ReviewController extends Controller
{
    /**
     * Store a new review and update the destination's average rating.
     */
    public function store(StoreReviewRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $destination = Destination::findOrFail($validated['destination_id']);

        // Prevent duplicate reviews by the same user on the same destination
        $existing = Review::where('user_id', auth()->id())
            ->where('destination_id', $destination->id)
            ->first();

        if ($existing) {
            return back()->with('error', 'You have already reviewed this destination.');
        }

        // Create the review
        Review::create([
            'user_id'        => auth()->id(),
            'destination_id' => $destination->id,
            'rating'         => (int) $validated['rating'],
            'comment'        => $validated['comment'],
        ]);

        // Recalculate the destination's average rating
        $avgRating = Review::where('destination_id', $destination->id)->avg('rating');
        $destination->update(['rating' => round($avgRating, 1)]);

        return back()->with('success', 'Your review has been submitted! ⭐');
    }

    /**
     * Delete a review (owner only).
     */
    public function destroy(string $id): RedirectResponse
    {
        $review = Review::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $destinationId = $review->destination_id;
        $review->delete();

        // Recalculate the destination's average rating after deletion
        $avgRating = Review::where('destination_id', $destinationId)->avg('rating');
        $destination = Destination::find($destinationId);

        if ($destination) {
            $destination->update(['rating' => $avgRating ? round($avgRating, 1) : 0]);
        }

        return back()->with('success', 'Review deleted successfully.');
    }
}
