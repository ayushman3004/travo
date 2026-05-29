<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * OpenAITravelService — generates AI-powered travel itineraries via Google Gemini API.
 *
 * Sends user preferences to the Gemini generateContent endpoint and parses
 * the structured JSON response into a format consumed by the result view.
 * Uses Gemini's knowledge of real destinations, hotels, restaurants, and activities
 * to produce authentic, destination-specific travel plans.
 */
class OpenAITravelService
{
    protected string $apiKey;
    protected string $model;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey  = config('services.gemini.key', '');
        $this->model   = 'gemini-2.5-flash';
        $this->baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models';
    }

    /**
     * Generate a complete AI-powered travel itinerary.
     *
     * @param  array  $preferences  Validated user preferences from the planner form
     * @return array  Structured trip result
     */
    public function generate(array $preferences): array
    {
        $prompt = $this->buildPrompt($preferences);

        if (empty($this->apiKey)) {
            Log::error('Gemini API key is not configured. Set GEMINI_API_KEY in .env');
            throw new \Exception('Google Gemini API key is not configured in the environment (.env file).');
        }

        try {
            $url = "{$this->baseUrl}/{$this->model}:generateContent?key={$this->apiKey}";

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->timeout(90)
            ->post($url, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature'     => 0.7,
                    'maxOutputTokens' => 8192,
                    'responseMimeType' => 'application/json',
                ],
            ]);

            if ($response->successful()) {
                $content = $response->json('candidates.0.content.parts.0.text', '');

                Log::info('Gemini API raw response received.', [
                    'length' => strlen($content),
                ]);

                // Clean any markdown code fences if present
                $content = $this->cleanJsonResponse($content);
                $parsed  = json_decode($content, true);

                if (is_array($parsed)) {
                    Log::info('Gemini API response parsed successfully.');
                    return $this->normalizeResult($parsed, $preferences);
                }

                throw new \Exception('Failed to parse AI response. The response was not valid JSON.');
            } else {
                $errorMessage = 'Gemini API request failed with status ' . $response->status();
                $body = $response->json();
                if (isset($body['error']['message'])) {
                    $errorMessage .= ': ' . $body['error']['message'];
                }
                throw new \Exception($errorMessage);
            }

        } catch (\Exception $e) {
            Log::error('Gemini API call failed.', [
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Clean potential markdown code fences from the JSON response.
     */
    protected function cleanJsonResponse(string $content): string
    {
        $content = trim($content);

        // Remove ```json ... ``` wrapping
        if (preg_match('/^```(?:json)?\s*\n?(.*?)\n?\s*```$/s', $content, $matches)) {
            $content = $matches[1];
        }

        return trim($content);
    }

    /**
     * Build the prompt sent to Gemini based on user preferences.
     */
    protected function buildPrompt(array $preferences): string
    {
        $destination    = $preferences['destination'] ?? 'a popular destination';
        $budget         = $preferences['budget'] ?? 'moderate';
        $travelers      = $preferences['travelers'] ?? 2;
        $duration       = $preferences['duration'] ?? '5 days';
        $travelStyle    = $preferences['travel_style'] ?? 'balanced';
        $interests      = !empty($preferences['interests']) ? implode(', ', $preferences['interests']) : 'general sightseeing';
        $foodPrefs      = $preferences['food_preferences'] ?? 'local cuisine';
        $hotelType      = $preferences['hotel_type'] ?? 'mid-range hotel';
        $transportation = $preferences['transportation'] ?? 'mixed';
        $activities     = !empty($preferences['activities']) ? implode(', ', $preferences['activities']) : 'various';
        $departureCity  = $preferences['departure_city'] ?? '';
        $travelMonth    = $preferences['travel_month'] ?? '';

        $daysCount = (int) filter_var($duration, FILTER_SANITIZE_NUMBER_INT);
        if ($daysCount < 1) {
            $daysCount = 5;
        }

        return <<<PROMPT
You are an expert travel planner with deep knowledge of real destinations worldwide. Create a DETAILED and AUTHENTIC travel itinerary based on REAL places, hotels, restaurants, and attractions.

IMPORTANT: All recommendations must be REAL, actually existing places. Use your knowledge of the destination to provide genuine hotel names, restaurant names, landmark names, and activity locations that travelers can actually visit.

**Trip Details:**
- Destination: {$destination}
- Budget Level: {$budget}
- Number of Travelers: {$travelers}
- Duration: {$duration} ({$daysCount} days)
- Travel Style: {$travelStyle}
- Interests: {$interests}
- Food Preferences: {$foodPrefs}
- Preferred Hotel Type: {$hotelType}
- Transportation Preference: {$transportation}
- Preferred Activities: {$activities}
- Departure City: {$departureCity}
- Travel Month: {$travelMonth}

Respond with ONLY a valid JSON object in this exact structure:

{
  "destination": "City/Region Name",
  "country": "Country Name",
  "overview": "A 2-3 sentence overview of the destination with specific highlights and why it's perfect for this type of trip.",
  "itinerary": [
    {
      "day": 1,
      "title": "Descriptive day title",
      "morning": {
        "activity": "Specific real activity with actual location name",
        "time": "8:00 AM - 12:00 PM",
        "tip": "Practical insider tip for this activity"
      },
      "afternoon": {
        "activity": "Specific real activity with actual location name",
        "time": "1:00 PM - 5:00 PM",
        "tip": "Practical insider tip"
      },
      "evening": {
        "activity": "Specific real activity with actual location name",
        "time": "6:00 PM - 10:00 PM",
        "tip": "Practical insider tip"
      }
    }
  ],
  "budget_breakdown": {
    "flights": 0,
    "accommodation": 0,
    "food": 0,
    "activities": 0,
    "transportation": 0,
    "miscellaneous": 0,
    "total": 0
  },
  "hotel_recommendations": [
    {
      "name": "Real Hotel Name",
      "type": "Luxury/Mid-Range/Budget",
      "price_per_night": 0,
      "description": "Brief description with actual amenities",
      "rating": 4.5
    }
  ],
  "activities": [
    {
      "name": "Real Activity/Attraction Name",
      "category": "Category",
      "estimated_cost": 0,
      "description": "Brief description of this real attraction"
    }
  ],
  "food_recommendations": [
    {
      "name": "Real Restaurant or Famous Local Dish",
      "type": "Fine Dining/Casual/Street Food",
      "price_range": "$ to $$$$",
      "description": "What makes this place special"
    }
  ],
  "packing_suggestions": ["Item 1", "Item 2"],
  "weather_overview": {
    "temperature": "Realistic temperature range for the travel month",
    "conditions": "Actual expected weather conditions",
    "what_to_expect": "Detailed weather summary specific to the destination and season"
  },
  "transportation": {
    "getting_there": "Specific real airports, airlines, or routes",
    "local_transport": "Real local transport options (metro, tuk-tuk, ferry, etc.)",
    "tips": "Specific practical transport tips for this destination"
  }
}

Generate exactly {$daysCount} days in the itinerary. All budget values must be realistic numeric amounts in INR (Indian Rupees ₹) appropriate for the budget level of ₹{$budget}. Include at least 3 real hotel recommendations, 4-6 real activities/attractions, 3-6 real food recommendations, and 8-12 destination-specific packing suggestions.
PROMPT;
    }

    /**
     * Normalize the API response to ensure all expected keys exist.
     */
    protected function normalizeResult(array $data, array $preferences): array
    {
        $defaults = [
            'destination'          => $preferences['destination'] ?? 'Unknown',
            'country'              => '',
            'overview'             => '',
            'itinerary'            => [],
            'budget_breakdown'     => [
                'flights'        => 0,
                'accommodation'  => 0,
                'food'           => 0,
                'activities'     => 0,
                'transportation' => 0,
                'miscellaneous'  => 0,
                'total'          => 0,
            ],
            'hotel_recommendations' => [],
            'activities'            => [],
            'food_recommendations'  => [],
            'packing_suggestions'   => [],
            'weather_overview'      => [],
            'transportation'        => [],
        ];

        $result = array_merge($defaults, $data);

        // Ensure budget_breakdown has all required keys
        if (is_array($result['budget_breakdown'])) {
            $result['budget_breakdown'] = array_merge(
                $defaults['budget_breakdown'],
                $result['budget_breakdown']
            );
        }

        return $result;
    }}
