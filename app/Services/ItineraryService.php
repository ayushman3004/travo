<?php

namespace App\Services;

/**
 * ItineraryService — generates a day-by-day travel itinerary.
 *
 * Uses curated activity templates organized by category and interest
 * to build a realistic travel plan for the given destination.
 */
class ItineraryService
{
    /**
     * Activity templates organized by category.
     * Each category contains arrays of morning, afternoon, and evening activities.
     */
    protected array $activities = [
        'Beach' => [
            'morning'   => [
                'Sunrise beach walk & photography',
                'Snorkeling in crystal clear waters',
                'Kayaking along the coastline',
                'Beach yoga & meditation session',
                'Surfing lessons at the local surf school',
                'Visit the coastal fish market',
            ],
            'afternoon' => [
                'Relax at a beachside cabana',
                'Explore tide pools and marine life',
                'Jet skiing & water sports',
                'Visit a nearby lighthouse',
                'Island hopping boat tour',
                'Beach volleyball tournament',
            ],
            'evening'   => [
                'Sunset dinner at a seafood restaurant',
                'Beach bonfire with live music',
                'Night market exploration',
                'Cocktails at a rooftop bar overlooking the ocean',
                'Stargazing on the beach',
                'Evening harbor cruise',
            ],
        ],
        'Mountain' => [
            'morning'   => [
                'Sunrise hike to the summit viewpoint',
                'Mountain trail trekking',
                'Visit alpine meadows & wildflowers',
                'Mountain biking on forest trails',
                'Birdwatching in the highland forest',
                'Rock climbing at the local crag',
            ],
            'afternoon' => [
                'Explore mountain villages & local culture',
                'Picnic by a mountain lake',
                'Zip-lining through the canopy',
                'Visit a mountain monastery or temple',
                'White water rafting adventure',
                'Photography tour of scenic overlooks',
            ],
            'evening'   => [
                'Dinner at a mountain lodge with panoramic views',
                'Campfire storytelling under the stars',
                'Hot springs soak',
                'Local craft beer tasting',
                'Night sky photography workshop',
                'Traditional folk music performance',
            ],
        ],
        'City' => [
            'morning'   => [
                'Walking tour of historic landmarks',
                'Visit the city\'s top museum',
                'Explore the central market & food hall',
                'Architectural photography walk',
                'Coffee tasting at artisanal cafés',
                'Morning jog in the city\'s main park',
            ],
            'afternoon' => [
                'Shopping in the fashion district',
                'Guided street art & graffiti tour',
                'Visit a rooftop observation deck',
                'Explore a bohemian neighborhood',
                'Take a cooking class with local cuisine',
                'River or canal boat cruise',
            ],
            'evening'   => [
                'Fine dining at a Michelin-starred restaurant',
                'Live jazz or music performance',
                'Night city bus tour of illuminated landmarks',
                'Cocktails at a speakeasy bar',
                'Theater or opera performance',
                'Rooftop bar with skyline views',
            ],
        ],
        'Cultural' => [
            'morning'   => [
                'Guided heritage walking tour',
                'Visit an ancient temple or cathedral',
                'Traditional craft workshop',
                'Explore a UNESCO World Heritage site',
                'Morning meditation at a sacred site',
                'Local cooking class with a family',
            ],
            'afternoon' => [
                'Museum & gallery hopping',
                'Traditional market exploration',
                'Attend a cultural dance performance',
                'Visit an artisan village',
                'Historical palace or fortress tour',
                'Traditional tea or coffee ceremony',
            ],
            'evening'   => [
                'Traditional dinner with folk entertainment',
                'Night tour of illuminated historical sites',
                'Local theater or puppet show',
                'Sunset ceremony at a sacred site',
                'Evening food walking tour',
                'Traditional music & dance show',
            ],
        ],
        'Adventure' => [
            'morning'   => [
                'Paragliding with a tandem instructor',
                'Jungle trekking expedition',
                'Scuba diving in coral reefs',
                'Canyoning & rappelling adventure',
                'Hot air balloon ride at dawn',
                'Mountain bike trail riding',
            ],
            'afternoon' => [
                'Bungee jumping from a bridge',
                'Safari or wildlife spotting tour',
                'Cave exploration & spelunking',
                'ATV off-road adventure',
                'Whitewater rafting grade IV rapids',
                'Zipline canopy tour',
            ],
            'evening'   => [
                'Campfire dinner in the wilderness',
                'Night safari or jungle walk',
                'Stargazing from a remote camp',
                'Adventure film screening under stars',
                'Local adventure sports bar hangout',
                'Planning next day\'s expedition over dinner',
            ],
        ],
        'Island' => [
            'morning'   => [
                'Catamaran sailing trip',
                'Snorkeling in hidden coves',
                'Sunrise paddleboarding',
                'Visit a local fishing village',
                'Explore mangrove forests by kayak',
                'Beach combing & shell collecting',
            ],
            'afternoon' => [
                'Island hopping tour by speedboat',
                'Scuba diving with tropical fish',
                'Relax in a hammock at a beach bar',
                'Explore volcanic landscapes',
                'Visit a sea turtle sanctuary',
                'Cliff jumping at secluded spots',
            ],
            'evening'   => [
                'Seafood BBQ on the beach',
                'Full moon party on the shore',
                'Sunset catamaran cruise',
                'Bioluminescent bay night tour',
                'Beachside spa & massage',
                'Tropical cocktails at a tiki bar',
            ],
        ],
    ];

    /**
     * Generate a day-by-day itinerary.
     *
     * @param string $category     Destination category
     * @param int    $days         Number of days
     * @param float  $budget       Total budget
     * @param array  $interests    User's interest tags
     * @return array Array of daily plans
     */
    public function generate(string $category, int $days, float $budget, array $interests = []): array
    {
        $categoryActivities = $this->activities[$category] ?? $this->activities['City'];
        $dailyBudget = $days > 0 ? round($budget / $days, 2) : $budget;
        $itinerary = [];

        for ($day = 1; $day <= $days; $day++) {
            // Rotate through activities to avoid repetition
            $morningIndex   = ($day - 1) % count($categoryActivities['morning']);
            $afternoonIndex = ($day - 1) % count($categoryActivities['afternoon']);
            $eveningIndex   = ($day - 1) % count($categoryActivities['evening']);

            $itinerary[] = [
                'day'       => $day,
                'title'     => $this->getDayTitle($day, $days),
                'morning'   => [
                    'activity'    => $categoryActivities['morning'][$morningIndex],
                    'time'        => '8:00 AM - 12:00 PM',
                    'icon'        => '🌅',
                ],
                'afternoon' => [
                    'activity'    => $categoryActivities['afternoon'][$afternoonIndex],
                    'time'        => '1:00 PM - 5:00 PM',
                    'icon'        => '☀️',
                ],
                'evening'   => [
                    'activity'    => $categoryActivities['evening'][$eveningIndex],
                    'time'        => '6:00 PM - 10:00 PM',
                    'icon'        => '🌙',
                ],
                'daily_budget' => $dailyBudget,
            ];
        }

        return $itinerary;
    }

    /**
     * Generate a descriptive title for each day.
     */
    protected function getDayTitle(int $day, int $totalDays): string
    {
        if ($day === 1) {
            return 'Arrival & First Impressions';
        }

        if ($day === $totalDays) {
            return 'Farewell & Departure';
        }

        $titles = [
            'Deep Dive & Exploration',
            'Hidden Gems Discovery',
            'Cultural Immersion',
            'Adventure & Thrills',
            'Relaxation & Rejuvenation',
            'Off the Beaten Path',
            'Local Experiences',
            'Nature & Wildlife',
        ];

        return $titles[($day - 2) % count($titles)];
    }
}
