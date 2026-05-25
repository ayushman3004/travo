<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeds sample reviews for destinations.
 */
class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $destinations = Destination::all();

        if ($users->isEmpty() || $destinations->isEmpty()) {
            return;
        }

        $comments = [
            5 => [
                'Absolutely breathtaking! One of the best trips I\'ve ever taken. The scenery was incredible and the locals were so welcoming.',
                'A dream come true! Everything exceeded my expectations. Would highly recommend to anyone looking for an unforgettable experience.',
                'Perfect destination for both adventure and relaxation. The views alone are worth the trip. Will definitely be coming back!',
            ],
            4 => [
                'Great destination with plenty to see and do. A few minor inconveniences but overall a wonderful experience.',
                'Really enjoyed our time here. Beautiful landscapes and great food. The only downside was the crowded tourist spots.',
                'Lovely place with so much character. The culture is rich and the people are friendly. Slightly expensive but worth it.',
            ],
            3 => [
                'Decent destination. Some areas were beautiful while others were a bit underwhelming. Good for a short trip.',
                'It was okay. The main attractions are nice but it didn\'t blow me away like I expected. Food was great though!',
            ],
        ];

        // Create 2-4 reviews per destination
        foreach ($destinations->take(15) as $destination) {
            $reviewCount = rand(2, 4);
            $usedUsers = [];

            for ($i = 0; $i < $reviewCount; $i++) {
                $user = $users->random();

                // Avoid duplicate reviews by same user
                if (in_array($user->id, $usedUsers)) {
                    continue;
                }
                $usedUsers[] = $user->id;

                $rating = collect([5, 5, 4, 4, 4, 3])->random();
                $comment = $comments[$rating][array_rand($comments[$rating])];

                Review::create([
                    'user_id'        => $user->id,
                    'destination_id' => $destination->id,
                    'rating'         => $rating,
                    'comment'        => $comment,
                ]);
            }

            // Update destination average rating
            $avgRating = Review::where('destination_id', $destination->id)->avg('rating');
            $destination->update(['rating' => round($avgRating, 1)]);
        }
    }
}
