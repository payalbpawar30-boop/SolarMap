<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Calculation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'city_id',
        'monthly_bill',
        'roof_area',
        'electricity_rate',
        'panel_efficiency',
        'system_size',
        'installation_cost',
        'annual_savings',
        'monthly_savings',
        'co2_reduction',
        'roi',
        'payback_period',
    ];

    protected function casts(): array
    {
        return [
            'monthly_bill' => 'decimal:2',
            'roof_area' => 'decimal:2',
            'electricity_rate' => 'decimal:2',
            'panel_efficiency' => 'decimal:2',
            'system_size' => 'decimal:2',
            'installation_cost' => 'decimal:2',
            'annual_savings' => 'decimal:2',
            'monthly_savings' => 'decimal:2',
            'co2_reduction' => 'decimal:2',
            'roi' => 'decimal:2',
            'payback_period' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }
}
