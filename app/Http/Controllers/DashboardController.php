<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\SavedTrip;
use App\Models\Trip;
use Illuminate\View\View;

/**
 * DashboardController — user's personal dashboard.
 */
class DashboardController extends Controller
{
    /**
     * Display the dashboard with user's trips, reviews, and saved destinations.
     */
    public function index(): View
    {
        $user = auth()->user();

        // Stats
        $totalTrips       = Trip::where('user_id', $user->id)->count();
        $totalReviews     = Review::where('user_id', $user->id)->count();
        $totalSaved       = SavedTrip::where('user_id', $user->id)->where('type', 'bookmark')->count();

        // Recent trips
        $recentTrips = Trip::where('user_id', $user->id)
            ->with('destination')
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        // Recent reviews
        $recentReviews = Review::where('user_id', $user->id)
            ->with('destination')
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        // Saved / bookmarked destinations
        $savedDestinations = SavedTrip::where('user_id', $user->id)
            ->where('type', 'bookmark')
            ->with('destination')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        return view('dashboard.index', compact(
            'user',
            'totalTrips',
            'totalReviews',
            'totalSaved',
            'recentTrips',
            'recentReviews',
            'savedDestinations'
        ));
    }
}
