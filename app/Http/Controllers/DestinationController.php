<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * DestinationController — handles destination listing and detail pages.
 */
class DestinationController extends Controller
{
    /**
     * Display a paginated listing of destinations with search & filters.
     */
    public function index(Request $request): View
    {
        $destinations = Destination::query()
            ->search($request->input('search'))
            ->filterByCategory($request->input('category'))
            ->filterByBudget($request->input('budget'))
            ->filterBySeason($request->input('season'))
            ->orderBy($request->input('sort', 'rating'), $request->input('order', 'desc'))
            ->paginate(12)
            ->withQueryString();

        // Data for filter dropdowns
        $categories = Destination::categories();
        $seasons    = ['Spring', 'Summer', 'Autumn', 'Winter', 'Year-round'];

        return view('destinations.index', compact('destinations', 'categories', 'seasons'));
    }

    /**
     * Display a single destination with reviews, weather, and related destinations.
     */
    public function show(string $id): View
    {
        $destination = Destination::findOrFail($id);

        // Load reviews with user data, paginated
        $reviews = $destination->reviews()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        // Find related destinations (same category, excluding current)
        $related = Destination::where('category', $destination->category)
            ->where('id', '!=', $destination->id)
            ->limit(4)
            ->get();

        // Check if the authenticated user has bookmarked this destination
        $isSaved   = false;
        $savedTripId = null;

        if (auth()->check()) {
            $savedTrip = auth()->user()->savedTrips()
                ->where('destination_id', $destination->id)
                ->where('type', 'bookmark')
                ->first();

            if ($savedTrip) {
                $isSaved     = true;
                $savedTripId = $savedTrip->id;
            }
        }

        return view('destinations.show', compact(
            'destination', 'reviews', 'related', 'isSaved', 'savedTripId'
        ));
    }
}
