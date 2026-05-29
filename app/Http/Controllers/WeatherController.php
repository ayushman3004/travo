<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Services\WeatherService;
use Illuminate\Http\JsonResponse;

/**
 * WeatherController — API endpoint for fetching weather data.
 */
class WeatherController extends Controller
{
    public function __construct(
        protected WeatherService $weatherService
    ) {}

    /**
     * Fetch weather data for a destination.
     * Returns JSON for AJAX consumption by the weather widget.
     */
    public function show(string $destination): JsonResponse
    {
        $dest = Destination::findOrFail($destination);

        $location = $dest->location;
        $lat = $location['lat'] ?? 0;
        $lng = $location['lng'] ?? 0;

        $weather = $this->weatherService->getWeather((float) $lat, (float) $lng);

        return response()->json($weather);
    }

    /**
     * Search weather by city name query.
     */
    public function search(string $query): JsonResponse
    {
        // Try to match a destination in the database first to get precise coordinates
        $dest = Destination::where('name', 'like', '%' . $query . '%')->first();

        if ($dest && isset($dest->location['lat']) && isset($dest->location['lng'])) {
            $lat = $dest->location['lat'];
            $lng = $dest->location['lng'];
            $weather = $this->weatherService->getWeather((float) $lat, (float) $lng);
            // Overwrite city name to match database destination name
            $weather['city'] = $dest->name;
            return response()->json($weather);
        }

        $weather = $this->weatherService->getWeatherByCity($query);

        return response()->json($weather);
    }
}
