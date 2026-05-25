<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * AiGeneratedTrip — stores AI-generated travel itineraries.
 *
 * @property int        $id
 * @property int        $user_id
 * @property array      $preferences
 * @property array      $result
 * @property string     $destination
 * @property string     $duration
 * @property float|null $estimated_budget
 */
class AiGeneratedTrip extends Model
{
    protected $fillable = [
        'user_id',
        'preferences',
        'result',
        'destination',
        'duration',
        'estimated_budget',
    ];

    protected function casts(): array
    {
        return [
            'preferences'      => 'array',
            'result'           => 'array',
            'estimated_budget' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
