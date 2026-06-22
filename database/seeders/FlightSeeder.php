<?php

namespace Database\Seeders;

use App\Models\Airline;
use App\Models\City;
use App\Models\Flight;
use Illuminate\Database\Seeder;

class FlightSeeder extends Seeder
{
    public function run(): void
    {
        $flights = [

            [
                'flight_number' => 'IR-721',
                'airline_code' => 'IR-721',
                'origin_code' => 'THR',
                'destination_code' => 'IST',
                'departure' => '2026-06-20 08:00:00',
                'arrival' => '2026-06-20 10:30:00',
                'price' => 250.00,
                'seats_available' => 120,
                'aircraft_type' => 'Boeing 737-800',
            ],

            [
                'flight_number' => 'IR-722',
                'airline_code' => 'IR-722',
                'origin_code' => 'IST',
                'destination_code' => 'THR',
                'departure' => '2026-06-20 12:00:00',
                'arrival' => '2026-06-20 14:30:00',
                'price' => 265.00,
                'seats_available' => 95,
                'aircraft_type' => 'Boeing 737-800',
            ],

            [
                'flight_number' => 'TK-101',
                'airline_code' => 'TK',
                'origin_code' => 'IST',
                'destination_code' => 'THR',
                'departure' => '2026-06-20 09:00:00',
                'arrival' => '2026-06-20 11:15:00',
                'price' => 320.00,
                'seats_available' => 150,
                'aircraft_type' => 'Airbus A321',
            ],

            [
                'flight_number' => 'TK-102',
                'airline_code' => 'TK',
                'origin_code' => 'THR',
                'destination_code' => 'IST',
                'departure' => '2026-06-20 17:00:00',
                'arrival' => '2026-06-20 19:20:00',
                'price' => 315.00,
                'seats_available' => 140,
                'aircraft_type' => 'Airbus A321',
            ],

            [
                'flight_number' => 'EK-201',
                'airline_code' => 'EK',
                'origin_code' => 'THR',
                'destination_code' => 'DXB',
                'departure' => '2026-06-20 06:00:00',
                'arrival' => '2026-06-20 08:00:00',
                'price' => 280.00,
                'seats_available' => 180,
                'aircraft_type' => 'Boeing 777',
            ],

            [
                'flight_number' => 'EK-202',
                'airline_code' => 'EK',
                'origin_code' => 'DXB',
                'destination_code' => 'THR',
                'departure' => '2026-06-20 18:00:00',
                'arrival' => '2026-06-20 20:00:00',
                'price' => 290.00,
                'seats_available' => 170,
                'aircraft_type' => 'Boeing 777',
            ],

            [
                'flight_number' => 'IR-801',
                'airline_code' => 'IR-721',
                'origin_code' => 'THR',
                'destination_code' => 'MHD',
                'departure' => '2026-06-20 07:30:00',
                'arrival' => '2026-06-20 09:00:00',
                'price' => 90.00,
                'seats_available' => 80,
                'aircraft_type' => 'ATR 72',
            ],

            [
                'flight_number' => 'IR-802',
                'airline_code' => 'IR-721',
                'origin_code' => 'MHD',
                'destination_code' => 'THR',
                'departure' => '2026-06-20 16:00:00',
                'arrival' => '2026-06-20 17:30:00',
                'price' => 95.00,
                'seats_available' => 85,
                'aircraft_type' => 'ATR 72',
            ],
        ];

        foreach ($flights as $flight) {

            $airline = Airline::where('code', $flight['airline_code'])->first();
            $origin = City::where('code', $flight['origin_code'])->first();
            $destination = City::where('code', $flight['destination_code'])->first();

            if (!$airline || !$origin || !$destination) {
                continue;
            }

            Flight::updateOrCreate(
                [
                    'flight_number' => $flight['flight_number'],
                ],
                [
                    'airline_id' => $airline->id,
                    'origin_id' => $origin->id,
                    'destination_id' => $destination->id,
                    'departure' => $flight['departure'],
                    'arrival' => $flight['arrival'],
                    'price' => $flight['price'],
                    'seats_available' => $flight['seats_available'],
                    'aircraft_type' => $flight['aircraft_type'],
                ]
            );
        }
    }
}