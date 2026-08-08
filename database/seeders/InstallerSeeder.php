<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Installer;
use Illuminate\Database\Seeder;

class InstallerSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Sunrise Solar Solutions', 'Mumbai', '+91-9820011223', 'Andheri East, Mumbai', 4.7, 65000],
            ['GreenVolt Energy', 'Mumbai', '+91-9820033445', 'Powai, Mumbai', 4.3, 58000],
            ['SolarTech Delhi', 'Delhi', '+91-9871122334', 'Connaught Place, Delhi', 4.6, 62000],
            ['Bright Future Solar', 'Delhi', '+91-9871155667', 'Dwarka, Delhi', 4.1, 55000],
            ['EcoRay Installers', 'Bengaluru', '+91-9900112233', 'Whitefield, Bengaluru', 4.8, 70000],
            ['SunPower Bengaluru', 'Bengaluru', '+91-9900445566', 'Koramangala, Bengaluru', 4.4, 60000],
            ['Solaris Pune', 'Pune', '+91-9765112233', 'Hinjewadi, Pune', 4.5, 59000],
            ['NextGen Solar Pune', 'Pune', '+91-9765445566', 'Kothrud, Pune', 4.2, 54000],
            ['Nashik Solar Hub', 'Nashik', '+91-9822112233', 'College Road, Nashik', 4.6, 57000],
            ['Godavari Green Energy', 'Nashik', '+91-9822445566', 'Gangapur Road, Nashik', 4.3, 52000],
            ['Ahmedabad SunTech', 'Ahmedabad', '+91-9723112233', 'Satellite, Ahmedabad', 4.7, 61000],
            ['Jaipur Ray Power', 'Jaipur', '+91-9782112233', 'Malviya Nagar, Jaipur', 4.4, 56000],
            ['Chennai Solar Grid', 'Chennai', '+91-9840112233', 'Adyar, Chennai', 4.5, 63000],
            ['Hyderabad Solar Works', 'Hyderabad', '+91-9848112233', 'Gachibowli, Hyderabad', 4.6, 60500],
            ['Nagpur Clean Energy', 'Nagpur', '+91-9860112233', 'Dharampeth, Nagpur', 4.2, 53000],
        ];

        foreach ($data as [$name, $cityName, $phone, $address, $rating, $price]) {
            $city = City::where('city_name', $cityName)->first();
            if (! $city) {
                continue;
            }
            Installer::updateOrCreate(
                ['company_name' => $name, 'city_id' => $city->id],
                [
                    'phone' => $phone,
                    'address' => $address,
                    'rating' => $rating,
                    'price' => $price,
                    'description' => "$name is a certified rooftop solar installer serving $cityName with quality panels and after-sales support.",
                ]
            );
        }
    }
}
