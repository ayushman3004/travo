<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTripRequest;
use App\Models\Destination;
use App\Models\Trip;
use App\Services\ItineraryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * TripController — CRUD for user trip itineraries.
 */
class TripController extends Controller
{
    public function __construct(
        protected ItineraryService $itineraryService
    ) {}

    /**
     * List the authenticated user's trips.
     */
    public function index(): View
    {
        $trips = Trip::where('user_id', auth()->id())
            ->with('destination')
            ->orderBy('created_at', 'desc')
            ->paginate(9);

        return view('trips.index', compact('trips'));
    }

    /**
     * Show the trip creation form.
     */
    public function create(): View
    {
        $destinations = Destination::orderBy('name')->get(['id', 'name', 'country', 'category']);

        return view('trips.create', compact('destinations'));
    }

    /**
     * Store a new trip and generate its itinerary.
     */
    public function store(StoreTripRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $destination = Destination::findOrFail($validated['destination_id']);

        // Generate itinerary using the service
        $itinerary = $this->itineraryService->generate(
            category:  $destination->category,
            days:      (int) $validated['days'],
            budget:    (float) $validated['budget'],
            interests: $validated['interests'] ?? [],
        );

        $trip = Trip::create([
            'user_id'        => auth()->id(),
            'destination_id' => $destination->id,
            'days'           => (int) $validated['days'],
            'budget'         => (float) $validated['budget'],
            'interests'      => $validated['interests'] ?? [],
            'itinerary'      => $itinerary,
        ]);

        return redirect()
            ->route('trips.show', $trip->id)
            ->with('success', 'Your trip to ' . $destination->name . ' has been planned! 🎉');
    }

    /**
     * Display a trip's detail with its itinerary.
     */
    public function show(string $id): View
    {
        $trip = Trip::where('id', $id)
            ->where('user_id', auth()->id())
            ->with('destination')
            ->firstOrFail();

        return view('trips.show', compact('trip'));
    }

    /**
     * Delete a trip.
     */
    public function destroy(string $id): RedirectResponse
    {
        $trip = Trip::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $trip->delete();

        return redirect()
            ->route('trips.index')
            ->with('success', 'Trip deleted successfully.');
    }
}
