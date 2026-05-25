<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Review model — user reviews for destinations (MySQL).
 *
 * @property int    $id
 * @property int    $user_id
 * @property int    $destination_id
 * @property int    $rating          1-5 star rating
 * @property string $comment
 */
class Review extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'destination_id',
        'rating',
        'comment',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
        ];
    }

    // ---- Relationships ----

    /**
     * The user who wrote this review.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The destination being reviewed.
     */
    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }
}
