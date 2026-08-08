<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Installer extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'city_id',
        'phone',
        'address',
        'rating',
        'price',
        'description',
        'logo',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'decimal:1',
            'price' => 'decimal:2',
        ];
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function scopeSearch($query, $term)
    {
        return $query->when($term, function ($q) use ($term) {
            $q->where('company_name', 'like', "%{$term}%");
        });
    }

    public function scopeInCity($query, $cityId)
    {
        return $query->when($cityId, fn ($q) => $q->where('city_id', $cityId));
    }

    public function scopeMinRating($query, $rating)
    {
        return $query->when($rating, fn ($q) => $q->where('rating', '>=', $rating));
    }

    public function scopeMaxPrice($query, $price)
    {
        return $query->when($price, fn ($q) => $q->where('price', '<=', $price));
    }
}
