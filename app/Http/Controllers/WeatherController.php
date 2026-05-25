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
}
