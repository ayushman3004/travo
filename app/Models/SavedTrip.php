<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * SavedTrip model — bookmarks and saved itineraries (MySQL).
 *
 * @property int         $id
 * @property int         $user_id
 * @property int         $destination_id
 * @property int|null    $trip_id
 * @property string      $type            'bookmark' or 'itinerary'
 */
class SavedTrip extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'destination_id',
        'trip_id',
        'type',
    ];

    // ---- Relationships ----

    /**
     * The user who saved this.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The destination that was saved.
     */
    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    /**
     * The trip (if saved as itinerary).
     */
    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}
