<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            // Iran
            ['code' => 'THR', 'name' => 'Tehran', 'country' => 'Iran'],
            ['code' => 'MHD', 'name' => 'Mashhad', 'country' => 'Iran'],
            ['code' => 'SYZ', 'name' => 'Shiraz', 'country' => 'Iran'],
            ['code' => 'IFN', 'name' => 'Isfahan', 'country' => 'Iran'],
            ['code' => 'TBZ', 'name' => 'Tabriz', 'country' => 'Iran'],

            // Turkey
            ['code' => 'IST', 'name' => 'Istanbul', 'country' => 'Turkey'],
            ['code' => 'ANK', 'name' => 'Ankara', 'country' => 'Turkey'],

            // UAE
            ['code' => 'DXB', 'name' => 'Dubai', 'country' => 'UAE'],
            ['code' => 'AUH', 'name' => 'Abu Dhabi', 'country' => 'UAE'],

            // UK
            ['code' => 'LHR', 'name' => 'London', 'country' => 'United Kingdom'],
            ['code' => 'MAN', 'name' => 'Manchester', 'country' => 'United Kingdom'],

            // Qatar
            ['code' => 'DOH', 'name' => 'Doha', 'country' => 'Qatar'],

            // Australia
            ['code' => 'SYD', 'name' => 'Sydney', 'country' => 'Australia'],
        ];

        foreach ($cities as $city) {
            City::updateOrCreate(
                ['code' => $city['code']],
                [
                    'name' => $city['name'],
                    'country' => $city['country'],
                ]
            );
        }
    }
}