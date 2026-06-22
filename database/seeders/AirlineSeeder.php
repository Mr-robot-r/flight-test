<?php

namespace Database\Seeders;

use App\Models\Airline;
use Illuminate\Database\Seeder;

class AirlineSeeder extends Seeder
{
    public function run(): void
    {
        $airlines = [
            [
                'code' => 'IR-721',
                'name' => 'Iran Air',
                'alias' => 'Homa',
                'country' => 'Iran',
                'active' => true,
            ],
            [
                'code' => 'IR-722',
                'name' => 'Mahan Air',
                'alias' => null,
                'country' => 'Iran',
                'active' => true,
            ],
            [
                'code' => 'TK',
                'name' => 'Turkish Airlines',
                'alias' => null,
                'country' => 'Turkey',
                'active' => true,
            ],
            [
                'code' => 'EK',
                'name' => 'Emirates',
                'alias' => null,
                'country' => 'UAE',
                'active' => true,
            ],
            [
                'code' => 'QR',
                'name' => 'Qatar Airways',
                'alias' => null,
                'country' => 'Qatar',
                'active' => true,
            ],
            [
                'code' => 'BA',
                'name' => 'British Airways',
                'alias' => null,
                'country' => 'United Kingdom',
                'active' => true,
            ],
            [
                'code' => 'LH',
                'name' => 'Lufthansa',
                'alias' => null,
                'country' => 'Germany',
                'active' => true,
            ],
            [
                'code' => 'AF',
                'name' => 'Air France',
                'alias' => null,
                'country' => 'France',
                'active' => true,
            ],
            [
                'code' => 'SV',
                'name' => 'Saudia',
                'alias' => null,
                'country' => 'Saudi Arabia',
                'active' => true,
            ],
            [
                'code' => 'AZ',
                'name' => 'ITA Airways',
                'alias' => 'Alitalia',
                'country' => 'Italy',
                'active' => true,
            ],
        ];

        foreach ($airlines as $airline) {
            Airline::updateOrCreate(
                ['code' => $airline['code']],
                [
                    'name' => $airline['name'],
                    'alias' => $airline['alias'],
                    'country' => $airline['country'],
                    'active' => $airline['active'],
                ]
            );
        }
    }
}