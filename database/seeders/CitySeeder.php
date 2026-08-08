<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            ['city_name' => 'Mumbai', 'average_sunlight' => 5.20],
            ['city_name' => 'Delhi', 'average_sunlight' => 5.60],
            ['city_name' => 'Bengaluru', 'average_sunlight' => 5.40],
            ['city_name' => 'Pune', 'average_sunlight' => 5.50],
            ['city_name' => 'Nashik', 'average_sunlight' => 5.70],
            ['city_name' => 'Ahmedabad', 'average_sunlight' => 5.90],
            ['city_name' => 'Jaipur', 'average_sunlight' => 6.00],
            ['city_name' => 'Chennai', 'average_sunlight' => 5.30],
            ['city_name' => 'Hyderabad', 'average_sunlight' => 5.45],
            ['city_name' => 'Nagpur', 'average_sunlight' => 5.80],
        ];

        foreach ($cities as $city) {
            City::updateOrCreate(['city_name' => $city['city_name']], $city);
        }
    }
}
