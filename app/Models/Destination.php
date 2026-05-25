<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Destination model — represents a travel destination in MySQL.
 *
 * @property int         $id
 * @property string      $name
 * @property string      $country
 * @property string      $description
 * @property string      $category     Beach|Mountain|City|Cultural|Adventure|Island
 * @property int         $budget_min
 * @property int         $budget_max
 * @property string      $budget_currency
 * @property float       $rating       Average rating (1-5)
 * @property string|null $best_season  Best season to visit
 * @property array       $images       Array of image URLs (JSON)
 * @property array|null  $location     ['lat' => float, 'lng' => float, 'address' => string] (JSON)
 */
class Destination extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'country',
        'description',
        'category',
        'budget_min',
        'budget_max',
        'budget_currency',
        'rating',
        'best_season',
        'images',
        'location',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'images'   => 'array',
            'location' => 'array',
            'rating'   => 'float',
        ];
    }

    // ---- Relationships ----

    /**
     * Reviews for this destination.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Trips to this destination.
     */
    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    /**
     * Users who saved/bookmarked this destination.
     */
    public function savedTrips()
    {
        return $this->hasMany(SavedTrip::class);
    }

    // ---- Query Scopes ----

    /**
     * Search destinations by name or country.
     */
    public function scopeSearch($query, ?string $term)
    {
        if ($term) {
            return $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('country', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%");
            });
        }

        return $query;
    }

    /**
     * Filter by category.
     */
    public function scopeFilterByCategory($query, ?string $category)
    {
        if ($category) {
            return $query->where('category', $category);
        }

        return $query;
    }

    /**
     * Filter by budget range using dedicated columns.
     */
    public function scopeFilterByBudget($query, ?string $budget)
    {
        if ($budget) {
            return match ($budget) {
                'low'    => $query->where('budget_max', '<=', 500),
                'medium' => $query->where('budget_max', '<=', 1500)->where('budget_min', '>=', 300),
                'high'   => $query->where('budget_min', '>=', 1000),
                default  => $query,
            };
        }

        return $query;
    }

    /**
     * Filter by best season.
     */
    public function scopeFilterBySeason($query, ?string $season)
    {
        if ($season) {
            return $query->where('best_season', $season);
        }

        return $query;
    }

    // ---- Accessors ----

    /**
     * Get the primary image or a fallback.
     */
    public function getPrimaryImageAttribute(): string
    {
        return $this->images[0] ?? 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=800&q=80';
    }

    /**
     * Get formatted budget string.
     */
    public function getFormattedBudgetAttribute(): string
    {
        $currency = $this->budget_currency ?? '$';
        return $currency . number_format($this->budget_min ?? 0) . ' - ' . $currency . number_format($this->budget_max ?? 0);
    }

    /**
     * Backwards-compatible bestSeason accessor (camelCase).
     */
    public function getBestSeasonAttribute(): ?string
    {
        return $this->attributes['best_season'] ?? null;
    }

    /**
     * Available categories for filtering.
     */
    public static function categories(): array
    {
        return ['Beach', 'Mountain', 'City', 'Cultural', 'Adventure', 'Island'];
    }
}
