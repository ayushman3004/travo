<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * WeatherService — fetches real-time weather data from OpenWeather API.
 *
 * Returns temperature, humidity, conditions, and icon for a given
 * latitude/longitude pair.
 */
class WeatherService
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey  = config('services.openweather.key', '');
        $this->baseUrl = config('services.openweather.base_url', 'https://api.openweathermap.org/data/2.5');
    }

    /**
     * Fetch current weather for a location.
     *
     * @param float $lat  Latitude
     * @param float $lon  Longitude
     * @return array Weather data or fallback on failure
     */
    public function getWeather(float $lat, float $lon): array
    {
        // Return fallback if no API key configured
        if (empty($this->apiKey) || $this->apiKey === 'your-openweather-api-key-here') {
            return $this->fallbackWeather();
        }

        try {
            $response = Http::timeout(5)->get("{$this->baseUrl}/weather", [
                'lat'   => $lat,
                'lon'   => $lon,
                'appid' => $this->apiKey,
                'units' => 'metric', // Celsius
            ]);

            if ($response->successful()) {
                $data = $response->json();

                return [
                    'temperature' => round($data['main']['temp'] ?? 0),
                    'feels_like'  => round($data['main']['feels_like'] ?? 0),
                    'humidity'    => $data['main']['humidity'] ?? 0,
                    'description' => ucfirst($data['weather'][0]['description'] ?? 'N/A'),
                    'icon'        => $data['weather'][0]['icon'] ?? '01d',
                    'icon_url'    => 'https://openweathermap.org/img/wn/' . ($data['weather'][0]['icon'] ?? '01d') . '@2x.png',
                    'wind_speed'  => round($data['wind']['speed'] ?? 0, 1),
                    'city'        => $data['name'] ?? '',
                    'country'     => $data['sys']['country'] ?? '',
                    'available'   => true,
                ];
            }

            Log::warning('WeatherService: API returned non-200', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            return $this->fallbackWeather();
        } catch (\Exception $e) {
            Log::error('WeatherService: Failed to fetch weather', [
                'error' => $e->getMessage(),
                'lat'   => $lat,
                'lon'   => $lon,
            ]);

            return $this->fallbackWeather();
        }
    }

    /**
     * Fetch current weather for a city name.
     *
     * @param string $city City name
     * @return array Weather data or fallback on failure
     */
    public function getWeatherByCity(string $city): array
    {
        if (empty($this->apiKey) || $this->apiKey === 'your-openweather-api-key-here') {
            return $this->fallbackWeather();
        }

        try {
            $response = Http::timeout(5)->get("{$this->baseUrl}/weather", [
                'q'     => $city,
                'appid' => $this->apiKey,
                'units' => 'metric', // Celsius
            ]);

            if ($response->successful()) {
                $data = $response->json();

                return [
                    'temperature' => round($data['main']['temp'] ?? 0),
                    'feels_like'  => round($data['main']['feels_like'] ?? 0),
                    'humidity'    => $data['main']['humidity'] ?? 0,
                    'description' => ucfirst($data['weather'][0]['description'] ?? 'N/A'),
                    'icon'        => $data['weather'][0]['icon'] ?? '01d',
                    'icon_url'    => 'https://openweathermap.org/img/wn/' . ($data['weather'][0]['icon'] ?? '01d') . '@2x.png',
                    'wind_speed'  => round($data['wind']['speed'] ?? 0, 1),
                    'city'        => $data['name'] ?? $city,
                    'country'     => $data['sys']['country'] ?? '',
                    'available'   => true,
                ];
            }

            Log::warning('WeatherService: API returned non-200 for city search', [
                'city'   => $city,
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            return $this->fallbackWeather();
        } catch (\Exception $e) {
            Log::error('WeatherService: Failed to fetch weather by city name', [
                'error' => $e->getMessage(),
                'city'   => $city,
            ]);

            return $this->fallbackWeather();
        }
    }

    /**
     * Fallback weather data when API is unavailable.
     */
    protected function fallbackWeather(): array
    {
        return [
            'temperature' => '--',
            'feels_like'  => '--',
            'humidity'    => '--',
            'description' => 'Weather data unavailable',
            'icon'        => '01d',
            'icon_url'    => 'https://openweathermap.org/img/wn/01d@2x.png',
            'wind_speed'  => '--',
            'city'        => '',
            'country'     => '',
            'available'   => false,
        ];
    }
}
