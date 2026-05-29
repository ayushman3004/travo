<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * HolidayPackage model — represents a predefined holiday package.
 *
 * @property int         $id
 * @property string      $title
 * @property string      $destination
 * @property string      $country
 * @property string      $duration
 * @property float       $price
 * @property string      $category
 * @property string      $description
 * @property array|null  $inclusions
 * @property array|null  $exclusions
 * @property string|null $image
 * @property float       $rating
 * @property bool        $featured
 */
class HolidayPackage extends Model
{
    protected $fillable = [
        'title',
        'destination',
        'country',
        'type',
        'region',
        'sub_destinations',
        'duration',
        'price',
        'category',
        'description',
        'inclusions',
        'exclusions',
        'image',
        'rating',
        'featured',
    ];

    protected function casts(): array
    {
        return [
            'inclusions'       => 'array',
            'exclusions'       => 'array',
            'sub_destinations' => 'array',
            'rating'           => 'float',
            'price'            => 'float',
            'featured'         => 'boolean',
        ];
    }

    // ---- Query Scopes ----

    public function scopeSearch($query, ?string $term)
    {
        if ($term) {
            return $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('destination', 'like', "%{$term}%")
                  ->orWhere('country', 'like', "%{$term}%")
                  ->orWhere('region', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%");
            });
        }
        return $query;
    }

    public function scopeFilterByType($query, ?string $type)
    {
        if ($type) {
            return $query->where('type', $type);
        }
        return $query;
    }

    public function scopeFilterByRegion($query, ?string $region)
    {
        if ($region) {
            return $query->where('region', $region);
        }
        return $query;
    }

    public function scopeFilterByCategory($query, ?string $category)
    {
        if ($category) {
            return $query->where('category', $category);
        }
        return $query;
    }

    public function scopeFilterByBudget($query, ?string $budget)
    {
        if ($budget) {
            return match ($budget) {
                'budget'  => $query->where('price', '<=', 42750),
                'mid'     => $query->where('price', '>', 42750)->where('price', '<=', 171000),
                'premium' => $query->where('price', '>', 171000)->where('price', '<=', 427500),
                'luxury'  => $query->where('price', '>', 427500),
                default   => $query,
            };
        }
        return $query;
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    // ---- Accessors ----

    public function getFormattedPriceAttribute(): string
    {
        return '₹' . number_format($this->price);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image ?? 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=800&q=80';
    }

    // ---- Static Helpers ----

    public static function categories(): array
    {
        return [
            'Honeymoon Packages',
            'Family Trips',
            'Solo Trips',
            'Friends Group Tours',
            'Luxury Holidays',
            'Budget Trips',
            'Adventure Tours',
            'Wildlife Safaris',
            'Cruise Packages',
            'Road Trips',
            'Weekend Getaways',
        ];
    }
}
