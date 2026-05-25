<?php

namespace App\Http\Controllers;

use App\Models\SavedTrip;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * SavedTripController — handles bookmarking destinations and saving trips.
 */
class SavedTripController extends Controller
{
    /**
     * Save/bookmark a destination or trip.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'destination_id' => ['required', 'integer', 'exists:destinations,id'],
            'trip_id'        => ['nullable', 'integer', 'exists:trips,id'],
            'type'           => ['required', 'string', 'in:bookmark,itinerary'],
        ]);

        // Check for existing bookmark to prevent duplicates
        $existing = SavedTrip::where('user_id', auth()->id())
            ->where('destination_id', $request->destination_id)
            ->where('type', $request->type)
            ->first();

        if ($existing) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Already saved', 'id' => $existing->id], 200);
            }
            return back()->with('info', 'This destination is already saved.');
        }

        $savedTrip = SavedTrip::create([
            'user_id'        => auth()->id(),
            'destination_id' => $request->destination_id,
            'trip_id'        => $request->trip_id,
            'type'           => $request->type,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Saved successfully!', 'id' => $savedTrip->id], 201);
        }

        return back()->with('success', 'Destination saved! 🔖');
    }

    /**
     * Remove a saved trip/bookmark.
     */
    public function destroy(string $id): JsonResponse|RedirectResponse
    {
        $savedTrip = SavedTrip::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $savedTrip->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Removed successfully']);
        }

        return back()->with('success', 'Removed from saved trips.');
    }
}
