<?php

namespace App\Http\Controllers;

use App\Models\AiGeneratedTrip;
use App\Models\Destination;
use App\Models\HolidayPackage;
use Illuminate\View\View;

/**
 * HomeController — handles the public landing page.
 */
class HomeController extends Controller
{
    /**
     * Display the home page with featured destinations,
     * trending places, and category highlights.
     */
    public function index(): View
    {
        // Featured destinations — hand-picked, highest rated
        $featured = Destination::orderBy('rating', 'desc')
            ->limit(6)
            ->get();

        // Trending — recently added or popular
        $trending = Destination::orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        // Category counts for the category section
        $categories = collect(Destination::categories())->map(function ($category) {
            return [
                'name'  => $category,
                'count' => Destination::where('category', $category)->count(),
                'icon'  => $this->getCategoryIcon($category),
                'image' => $this->getCategoryImage($category),
            ];
        });

        // Featured holiday packages for homepage
        $featuredPackages = HolidayPackage::featured()
            ->orderBy('rating', 'desc')
            ->limit(4)
            ->get();

        $destinationsList = Destination::orderBy('name')->get(['id', 'name', 'country']);

        if (auth()->check()) {
            $user = auth()->user();
            $plannedTripsCount = $user->trips()->count() + AiGeneratedTrip::where('user_id', $user->id)->count();
            $savedPlacesCount = $user->savedTrips()->count();
            $reviewsCount = $user->reviews()->count();

            $recentManualTrips = $user->trips()->with('destination')->latest()->limit(3)->get();
            $recentAiTrips = AiGeneratedTrip::where('user_id', $user->id)->latest()->limit(3)->get();

            return view('home.index', compact(
                'featured', 'trending', 'categories', 'featuredPackages',
                'plannedTripsCount', 'savedPlacesCount', 'reviewsCount',
                'recentManualTrips', 'recentAiTrips', 'destinationsList'
            ));
        }

        return view('home.index', compact('featured', 'trending', 'categories', 'featuredPackages', 'destinationsList'));
    }

    /**
     * Get an emoji icon for each category.
     */
    protected function getCategoryIcon(string $category): string
    {
        return match ($category) {
            'Beach'     => '🏖️',
            'Mountain'  => '🏔️',
            'City'      => '🏙️',
            'Cultural'  => '🏛️',
            'Adventure' => '🧗',
            'Island'    => '🏝️',
            default     => '📍',
        };
    }

    /**
     * Get a representative image URL for each category.
     */
    protected function getCategoryImage(string $category): string
    {
        return match ($category) {
            'Beach'     => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600&q=80',
            'Mountain'  => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=600&q=80',
            'City'      => 'https://images.unsplash.com/photo-1480714378408-67cf0d13bc1b?w=600&q=80',
            'Cultural'  => 'https://images.unsplash.com/photo-1548013146-72479768bada?w=600&q=80',
            'Adventure' => 'https://images.unsplash.com/photo-1530789253388-582c481c54b0?w=600&q=80',
            'Island'    => 'https://images.unsplash.com/photo-1559128010-7c1ad6e1b6a5?w=600&q=80',
            default     => 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=600&q=80',
        };
    }
}
