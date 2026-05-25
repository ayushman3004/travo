<?php

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Seeder;

/**
 * Seeds 20+ curated real-world destinations across all categories.
 */
class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $destinations = [
            // ── Beach ──────────────────────────────────
            [
                'name'            => 'Maldives',
                'country'         => 'Maldives',
                'description'     => 'A tropical paradise in the Indian Ocean, the Maldives is famous for its crystal-clear turquoise waters, pristine white-sand beaches, and overwater bungalows. This archipelago of 26 atolls offers world-class snorkeling, diving, and pure relaxation in one of the most beautiful settings on Earth.',
                'category'        => 'Beach',
                'budget_min'      => 2000,
                'budget_max'      => 5000,
                'budget_currency' => '$',
                'rating'          => 4.8,
                'best_season'     => 'Winter',
                'images'          => json_encode([
                    'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=800&q=80',
                    'https://images.unsplash.com/photo-1573843981267-be1999ff37cd?w=800&q=80',
                    'https://images.unsplash.com/photo-1590523741831-ab7e8b8f9c7f?w=800&q=80',
                ]),
                'location'        => json_encode(['lat' => 3.2028, 'lng' => 73.2207, 'address' => 'Maldives, Indian Ocean']),
            ],
            [
                'name'            => 'Bali',
                'country'         => 'Indonesia',
                'description'     => 'Known as the Island of the Gods, Bali enchants visitors with its lush rice terraces, ancient temples, vibrant arts scene, and stunning beaches. From the cultural heart of Ubud to the surf breaks of Uluwatu, Bali offers an unforgettable blend of spirituality, adventure, and tropical beauty.',
                'category'        => 'Beach',
                'budget_min'      => 500,
                'budget_max'      => 1500,
                'budget_currency' => '$',
                'rating'          => 4.7,
                'best_season'     => 'Summer',
                'images'          => json_encode([
                    'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=800&q=80',
                    'https://images.unsplash.com/photo-1555400038-63f5ba517a47?w=800&q=80',
                    'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?w=800&q=80',
                ]),
                'location'        => json_encode(['lat' => -8.3405, 'lng' => 115.0920, 'address' => 'Bali, Indonesia']),
            ],
            [
                'name'            => 'Cancún',
                'country'         => 'Mexico',
                'description'     => 'Cancún dazzles with its powdery white sand beaches, turquoise Caribbean waters, and vibrant nightlife. Explore ancient Mayan ruins at Chichén Itzá, swim in mystical cenotes, or simply relax at an all-inclusive resort along the stunning Hotel Zone.',
                'category'        => 'Beach',
                'budget_min'      => 800,
                'budget_max'      => 2500,
                'budget_currency' => '$',
                'rating'          => 4.5,
                'best_season'     => 'Winter',
                'images'          => json_encode([
                    'https://images.unsplash.com/photo-1552074284-5e88ef1aef18?w=800&q=80',
                    'https://images.unsplash.com/photo-1510097467424-192d713fd8b2?w=800&q=80',
                ]),
                'location'        => json_encode(['lat' => 21.1619, 'lng' => -86.8515, 'address' => 'Cancún, Quintana Roo, Mexico']),
            ],

            // ── Mountain ───────────────────────────────
            [
                'name'            => 'Swiss Alps',
                'country'         => 'Switzerland',
                'description'     => 'The Swiss Alps offer breathtaking mountain scenery with snow-capped peaks, pristine lakes, and charming villages. Whether you\'re skiing in winter, hiking in summer, or riding scenic trains through mountain passes, Switzerland delivers unparalleled natural beauty and luxury.',
                'category'        => 'Mountain',
                'budget_min'      => 2000,
                'budget_max'      => 5000,
                'budget_currency' => '$',
                'rating'          => 4.9,
                'best_season'     => 'Year-round',
                'images'          => json_encode([
                    'https://images.unsplash.com/photo-1531366936337-7c912a4589a7?w=800&q=80',
                    'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&q=80',
                    'https://images.unsplash.com/photo-1491555103944-7c647fd857e6?w=800&q=80',
                ]),
                'location'        => json_encode(['lat' => 46.8182, 'lng' => 8.2275, 'address' => 'Swiss Alps, Switzerland']),
            ],
            [
                'name'            => 'Manali',
                'country'         => 'India',
                'description'     => 'Nestled in the Himalayas of Himachal Pradesh, Manali is a paradise for adventure seekers and nature lovers. With snow-covered peaks, lush pine forests, hot springs, and the famous Rohtang Pass, Manali offers trekking, paragliding, and serene mountain escapes.',
                'category'        => 'Mountain',
                'budget_min'      => 200,
                'budget_max'      => 600,
                'budget_currency' => '$',
                'rating'          => 4.4,
                'best_season'     => 'Summer',
                'images'          => json_encode([
                    'https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?w=800&q=80',
                    'https://images.unsplash.com/photo-1585409677983-0f6c41ca9c3b?w=800&q=80',
                ]),
                'location'        => json_encode(['lat' => 32.2396, 'lng' => 77.1887, 'address' => 'Manali, Himachal Pradesh, India']),
            ],
            [
                'name'            => 'Patagonia',
                'country'         => 'Argentina',
                'description'     => 'Patagonia is a wild, remote region of South America known for dramatic glaciers, towering granite peaks, and pristine wilderness. Trek through Torres del Paine, witness the Perito Moreno glacier, and experience some of the most spectacular landscapes on the planet.',
                'category'        => 'Mountain',
                'budget_min'      => 1200,
                'budget_max'      => 3000,
                'budget_currency' => '$',
                'rating'          => 4.8,
                'best_season'     => 'Spring',
                'images'          => json_encode([
                    'https://images.unsplash.com/photo-1531794804724-3ef672f31f22?w=800&q=80',
                    'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=800&q=80',
                ]),
                'location'        => json_encode(['lat' => -50.3367, 'lng' => -72.2646, 'address' => 'Patagonia, Argentina']),
            ],

            // ── City ───────────────────────────────────
            [
                'name'            => 'Tokyo',
                'country'         => 'Japan',
                'description'     => 'Tokyo seamlessly blends ultramodern technology with traditional temples and gardens. From the bustling Shibuya crossing to the serene Meiji Shrine, world-class sushi restaurants to quirky themed cafes, Japan\'s capital offers an endlessly fascinating cultural experience.',
                'category'        => 'City',
                'budget_min'      => 1000,
                'budget_max'      => 3000,
                'budget_currency' => '$',
                'rating'          => 4.8,
                'best_season'     => 'Spring',
                'images'          => json_encode([
                    'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=800&q=80',
                    'https://images.unsplash.com/photo-1503899036084-c55cdd92da26?w=800&q=80',
                    'https://images.unsplash.com/photo-1536098561742-ca998e48cbcc?w=800&q=80',
                ]),
                'location'        => json_encode(['lat' => 35.6762, 'lng' => 139.6503, 'address' => 'Tokyo, Japan']),
            ],
            [
                'name'            => 'Paris',
                'country'         => 'France',
                'description'     => 'The City of Light captivates with its iconic landmarks, world-class museums, exquisite cuisine, and romantic atmosphere. From the Eiffel Tower to the Louvre, from charming Montmartre to the Champs-Élysées, Paris remains the epitome of elegance and culture.',
                'category'        => 'City',
                'budget_min'      => 1500,
                'budget_max'      => 4000,
                'budget_currency' => '$',
                'rating'          => 4.7,
                'best_season'     => 'Spring',
                'images'          => json_encode([
                    'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=800&q=80',
                    'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?w=800&q=80',
                    'https://images.unsplash.com/photo-1431274172761-fca41d930114?w=800&q=80',
                ]),
                'location'        => json_encode(['lat' => 48.8566, 'lng' => 2.3522, 'address' => 'Paris, France']),
            ],
            [
                'name'            => 'New York City',
                'country'         => 'United States',
                'description'     => 'The Big Apple pulses with energy 24/7. From Broadway shows to Central Park, Times Square to Brooklyn Bridge, world-class museums to incredible food scenes — NYC is a melting pot of culture, entertainment, and ambition that never sleeps.',
                'category'        => 'City',
                'budget_min'      => 1500,
                'budget_max'      => 4000,
                'budget_currency' => '$',
                'rating'          => 4.6,
                'best_season'     => 'Autumn',
                'images'          => json_encode([
                    'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?w=800&q=80',
                    'https://images.unsplash.com/photo-1534430480872-3498386e7856?w=800&q=80',
                ]),
                'location'        => json_encode(['lat' => 40.7128, 'lng' => -74.0060, 'address' => 'New York, NY, USA']),
            ],
            [
                'name'            => 'Dubai',
                'country'         => 'United Arab Emirates',
                'description'     => 'Dubai is a dazzling metropolis where futuristic skyscrapers meet golden desert dunes. Home to the world\'s tallest building, luxury shopping malls, artificial islands, and a vibrant food scene, Dubai represents the pinnacle of modern ambition and Arabian hospitality.',
                'category'        => 'City',
                'budget_min'      => 1200,
                'budget_max'      => 4000,
                'budget_currency' => '$',
                'rating'          => 4.5,
                'best_season'     => 'Winter',
                'images'          => json_encode([
                    'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=800&q=80',
                    'https://images.unsplash.com/photo-1518684079-3c830dcef090?w=800&q=80',
                ]),
                'location'        => json_encode(['lat' => 25.2048, 'lng' => 55.2708, 'address' => 'Dubai, UAE']),
            ],

            // ── Cultural ──────────────────────────────
            [
                'name'            => 'Kyoto',
                'country'         => 'Japan',
                'description'     => 'Japan\'s ancient capital is a treasure trove of over 2,000 temples, traditional tea houses, geisha districts, and stunning bamboo forests. Kyoto preserves the essence of traditional Japanese culture while offering beautiful cherry blossoms in spring and vivid fall foliage.',
                'category'        => 'Cultural',
                'budget_min'      => 800,
                'budget_max'      => 2500,
                'budget_currency' => '$',
                'rating'          => 4.9,
                'best_season'     => 'Spring',
                'images'          => json_encode([
                    'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?w=800&q=80',
                    'https://images.unsplash.com/photo-1528360983277-13d401cdc186?w=800&q=80',
                ]),
                'location'        => json_encode(['lat' => 35.0116, 'lng' => 135.7681, 'address' => 'Kyoto, Japan']),
            ],
            [
                'name'            => 'Jaipur',
                'country'         => 'India',
                'description'     => 'The Pink City of India dazzles with magnificent palaces, ancient forts, and vibrant bazaars. From the iconic Hawa Mahal to the grand Amber Fort, Jaipur showcases the rich heritage of Rajasthan with its stunning architecture, colorful textiles, and warm hospitality.',
                'category'        => 'Cultural',
                'budget_min'      => 200,
                'budget_max'      => 500,
                'budget_currency' => '$',
                'rating'          => 4.5,
                'best_season'     => 'Winter',
                'images'          => json_encode([
                    'https://images.unsplash.com/photo-1548013146-72479768bada?w=800&q=80',
                    'https://images.unsplash.com/photo-1599661046289-e31897846e41?w=800&q=80',
                ]),
                'location'        => json_encode(['lat' => 26.9124, 'lng' => 75.7873, 'address' => 'Jaipur, Rajasthan, India']),
            ],
            [
                'name'            => 'Marrakech',
                'country'         => 'Morocco',
                'description'     => 'Marrakech immerses visitors in a sensory feast of vibrant souks, ornate palaces, and aromatic spice markets. The ancient medina, Jardin Majorelle, and the bustling Jemaa el-Fnaa square create an unforgettable tapestry of Moroccan culture and craftsmanship.',
                'category'        => 'Cultural',
                'budget_min'      => 400,
                'budget_max'      => 1200,
                'budget_currency' => '$',
                'rating'          => 4.4,
                'best_season'     => 'Spring',
                'images'          => json_encode([
                    'https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?w=800&q=80',
                    'https://images.unsplash.com/photo-1489749798305-4fea3ae63d43?w=800&q=80',
                ]),
                'location'        => json_encode(['lat' => 31.6295, 'lng' => -7.9811, 'address' => 'Marrakech, Morocco']),
            ],
            [
                'name'            => 'Machu Picchu',
                'country'         => 'Peru',
                'description'     => 'The ancient Incan citadel sits high in the Andes Mountains, surrounded by lush cloud forests and dramatic peaks. This UNESCO World Heritage Site is one of the New Seven Wonders of the World, offering a mystical journey through history and breathtaking mountain scenery.',
                'category'        => 'Cultural',
                'budget_min'      => 800,
                'budget_max'      => 2500,
                'budget_currency' => '$',
                'rating'          => 4.9,
                'best_season'     => 'Winter',
                'images'          => json_encode([
                    'https://images.unsplash.com/photo-1587595431973-160d0d94add1?w=800&q=80',
                    'https://images.unsplash.com/photo-1526392060635-9d6019884377?w=800&q=80',
                ]),
                'location'        => json_encode(['lat' => -13.1631, 'lng' => -72.5450, 'address' => 'Machu Picchu, Cusco Region, Peru']),
            ],

            // ── Adventure ──────────────────────────────
            [
                'name'            => 'Queenstown',
                'country'         => 'New Zealand',
                'description'     => 'The adventure capital of the world! Queenstown sits on the shores of Lake Wakatipu surrounded by dramatic mountains. Bungee jumping, skydiving, jet boating, hiking, and skiing — if it pumps your adrenaline, Queenstown has it, all wrapped in stunning Lord of the Rings scenery.',
                'category'        => 'Adventure',
                'budget_min'      => 1200,
                'budget_max'      => 3500,
                'budget_currency' => '$',
                'rating'          => 4.8,
                'best_season'     => 'Year-round',
                'images'          => json_encode([
                    'https://images.unsplash.com/photo-1589871973318-9ca1258faa5d?w=800&q=80',
                    'https://images.unsplash.com/photo-1507699622108-4be3abd695ad?w=800&q=80',
                ]),
                'location'        => json_encode(['lat' => -45.0312, 'lng' => 168.6626, 'address' => 'Queenstown, New Zealand']),
            ],
            [
                'name'            => 'Costa Rica',
                'country'         => 'Costa Rica',
                'description'     => 'Costa Rica is a nature lover\'s paradise bursting with biodiversity. Zip-line through cloud forests, surf Pacific waves, spot exotic wildlife in national parks, and relax in natural hot springs near active volcanoes. Pura Vida — the pure life — awaits!',
                'category'        => 'Adventure',
                'budget_min'      => 700,
                'budget_max'      => 2000,
                'budget_currency' => '$',
                'rating'          => 4.6,
                'best_season'     => 'Winter',
                'images'          => json_encode([
                    'https://images.unsplash.com/photo-1500759285222-a95626b934cb?w=800&q=80',
                    'https://images.unsplash.com/photo-1530789253388-582c481c54b0?w=800&q=80',
                ]),
                'location'        => json_encode(['lat' => 9.7489, 'lng' => -83.7534, 'address' => 'Costa Rica']),
            ],
            [
                'name'            => 'Interlaken',
                'country'         => 'Switzerland',
                'description'     => 'Nestled between two stunning Alpine lakes, Interlaken is Europe\'s adrenaline hub. Paraglide over the Alps, canyon jump, skydive with mountain backdrops, or take the scenic train to Jungfraujoch — the Top of Europe at 3,454 meters.',
                'category'        => 'Adventure',
                'budget_min'      => 1500,
                'budget_max'      => 4000,
                'budget_currency' => '$',
                'rating'          => 4.7,
                'best_season'     => 'Summer',
                'images'          => json_encode([
                    'https://images.unsplash.com/photo-1527668752968-14dc70a27c95?w=800&q=80',
                    'https://images.unsplash.com/photo-1594322436404-5a0526db4d13?w=800&q=80',
                ]),
                'location'        => json_encode(['lat' => 46.6863, 'lng' => 7.8632, 'address' => 'Interlaken, Switzerland']),
            ],

            // ── Island ─────────────────────────────────
            [
                'name'            => 'Santorini',
                'country'         => 'Greece',
                'description'     => 'Santorini\'s iconic white-washed buildings with blue domes perched on volcanic cliffs create one of the world\'s most photographed scenes. Watch legendary sunsets from Oia, swim in hot springs, explore ancient Akrotiri, and savor Mediterranean cuisine with caldera views.',
                'category'        => 'Island',
                'budget_min'      => 1200,
                'budget_max'      => 3500,
                'budget_currency' => '$',
                'rating'          => 4.9,
                'best_season'     => 'Summer',
                'images'          => json_encode([
                    'https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?w=800&q=80',
                    'https://images.unsplash.com/photo-1613395877344-13d4a8e0d49e?w=800&q=80',
                    'https://images.unsplash.com/photo-1559128010-7c1ad6e1b6a5?w=800&q=80',
                ]),
                'location'        => json_encode(['lat' => 36.3932, 'lng' => 25.4615, 'address' => 'Santorini, Greece']),
            ],
            [
                'name'            => 'Phuket',
                'country'         => 'Thailand',
                'description'     => 'Thailand\'s largest island offers stunning beaches, crystal-clear waters, and a lively nightlife scene. Explore the old town\'s Sino-Portuguese architecture, visit the iconic Big Buddha, island-hop to Phi Phi Islands, and enjoy world-class Thai cuisine at affordable prices.',
                'category'        => 'Island',
                'budget_min'      => 400,
                'budget_max'      => 1200,
                'budget_currency' => '$',
                'rating'          => 4.5,
                'best_season'     => 'Winter',
                'images'          => json_encode([
                    'https://images.unsplash.com/photo-1589394815804-964ed0be2eb5?w=800&q=80',
                    'https://images.unsplash.com/photo-1506665531195-3566af2b4dfa?w=800&q=80',
                ]),
                'location'        => json_encode(['lat' => 7.8804, 'lng' => 98.3923, 'address' => 'Phuket, Thailand']),
            ],
            [
                'name'            => 'Fiji',
                'country'         => 'Fiji',
                'description'     => 'Fiji is a South Pacific paradise of 333 islands with coral reefs, palm-fringed beaches, and warm Fijian hospitality. Snorkel vibrant reefs, visit traditional villages, kayak turquoise lagoons, and experience the legendary "Bula!" welcome that makes Fiji truly special.',
                'category'        => 'Island',
                'budget_min'      => 1500,
                'budget_max'      => 4000,
                'budget_currency' => '$',
                'rating'          => 4.6,
                'best_season'     => 'Winter',
                'images'          => json_encode([
                    'https://images.unsplash.com/photo-1575408264798-b50b252663e6?w=800&q=80',
                    'https://images.unsplash.com/photo-1584464491033-06628f3a6b7b?w=800&q=80',
                ]),
                'location'        => json_encode(['lat' => -17.7134, 'lng' => 178.0650, 'address' => 'Fiji, South Pacific']),
            ],
        ];

        foreach ($destinations as $destination) {
            Destination::create($destination);
        }
    }
}
