<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Train;
use Illuminate\Database\Seeder;

class TrainSeeder extends Seeder
{
    public function run(): void
    {
        $trains = [
            [
                'code' => 'TR-101',
                'name' => 'تهران-مشهد اکسپرس',
                'type' => 'express',
                'iata_code' => 'THR-MHD',
                'origin_code' => 'THR',
                'destination_code' => 'MHD',
                'departure_time' => '08:00',
                'arrival_time' => '14:30',
                'base_price' => 45.00,
            ],
            [
                'code' => 'TR-102',
                'name' => 'مشهد-تهران اکسپرس',
                'type' => 'express',
                'iata_code' => 'MHD-THR',
                'origin_code' => 'MHD',
                'destination_code' => 'THR',
                'departure_time' => '16:00',
                'arrival_time' => '22:30',
                'base_price' => 48.00,
            ],
            [
                'code' => 'TR-202',
                'name' => 'استانبول-آنکارا سریع‌السیر',
                'type' => 'high_speed',
                'iata_code' => 'IST-ANK',
                'origin_code' => 'IST',
                'destination_code' => 'ANK',
                'departure_time' => '09:30',
                'arrival_time' => '11:45',
                'base_price' => 35.00,
            ],
            // بقیه رکوردها...
        ];

        foreach ($trains as $train) {

            $origin = City::where('code', $train['origin_code'])->first();
            $destination = City::where('code', $train['destination_code'])->first();

            if (! $origin || ! $destination) {
                continue;
            }

            Train::updateOrCreate(
                ['code' => $train['code']],
                [
                    'name' => $train['name'],
                    'type' => $train['type'],
                    'iata_code' => $train['iata_code'],
                    'origin_id' => $origin->id,
                    'destination_id' => $destination->id,
                    'departure_time' => $train['departure_time'],
                    'arrival_time' => $train['arrival_time'],
                    'base_price' => $train['base_price'],
                ]
            );
        }
    }
}