<?php

namespace Database\Seeders;

use App\Models\Train;
use App\Models\TrainWagon;
use Illuminate\Database\Seeder;

class TrainWagonSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'TR-101' => [
                'wagons' => [
                    [
                        'number' => 1,
                        'type' => 'coupe',
                        'capacity' => 4,
                        'price_multiplier' => 1.0,
                        'description' => 'کوپه استاندارد ۴ نفره',
                    ],
                    [
                        'number' => 2,
                        'type' => 'coupe',
                        'capacity' => 4,
                        'price_multiplier' => 1.0,
                        'description' => 'کوپه استاندارد ۴ نفره',
                    ],
                    [
                        'number' => 3,
                        'type' => 'economy',
                        'capacity' => 6,
                        'price_multiplier' => 0.7,
                        'description' => 'اقتصادی ۶ صندلی',
                    ],
                    [
                        'number' => 4,
                        'type' => 'business',
                        'capacity' => 2,
                        'price_multiplier' => 1.8,
                        'description' => 'بیزینس ۲ نفره',
                    ],
                ],
            ],

            'TR-102' => [
                'wagons' => [
                    [
                        'number' => 1,
                        'type' => 'coupe',
                        'capacity' => 4,
                        'price_multiplier' => 1.0,
                        'description' => 'کوپه استاندارد ۴ نفره',
                    ],
                    [
                        'number' => 2,
                        'type' => 'coupe',
                        'capacity' => 4,
                        'price_multiplier' => 1.0,
                        'description' => 'کوپه استاندارد ۴ نفره',
                    ],
                    [
                        'number' => 3,
                        'type' => 'economy',
                        'capacity' => 6,
                        'price_multiplier' => 0.7,
                        'description' => 'اقتصادی ۶ صندلی',
                    ],
                    [
                        'number' => 4,
                        'type' => 'business',
                        'capacity' => 2,
                        'price_multiplier' => 1.8,
                        'description' => 'بیزینس ۲ نفره',
                    ],
                ],
            ],

            // بقیه قطارها...
        ];

        foreach ($data as $trainCode => $trainData) {

            $train = Train::where('code', $trainCode)->first();

            if (! $train) {
                continue;
            }

            foreach ($trainData['wagons'] as $wagon) {

                TrainWagon::updateOrCreate(
                    [
                        'train_id' => $train->id,
                        'wagon_number' => $wagon['number'],
                    ],
                    [
                        'wagon_type' => $wagon['type'],
                        'capacity' => $wagon['capacity'],
                        'price_multiplier' => $wagon['price_multiplier'],
                        'description' => $wagon['description'],
                    ]
                );
            }
        }
    }
}