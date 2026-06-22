<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Train;
use App\Models\Flight;
use Illuminate\Http\Request;

class TransportController extends Controller
{
    /**
     * Search transport by IATA route
     * مثال: THR-MHD
     */
    public function search(Request $request)
    {
        $validated = $request->validate([
            'iata' => ['required', 'string'],
        ]);

        $parts = explode('-', $validated['iata']);

        if (count($parts) !== 2) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid IATA format. Use THR-MHD',
            ], 422);
        }

        [$originCode, $destinationCode] = $parts;

        /**
         * TRAINS
         */
        $trains = Train::with(['origin', 'destination'])
            ->whereHas('origin', fn ($q) => $q->where('code', $originCode))
            ->whereHas('destination', fn ($q) => $q->where('code', $destinationCode))
            ->get()
            ->map(function ($train) {
                return [
                    'type' => 'train',
                    'id' => $train->id,
                    'code' => $train->code,
                    'name' => $train->name,
                    'iata_code' => $train->iata_code,
                    'origin' => $train->origin?->code,
                    'destination' => $train->destination?->code,
                    'departure_time' => $train->departure_time,
                    'arrival_time' => $train->arrival_time,
                    'base_price' => $train->base_price,
                ];
            });

        /**
         * FLIGHTS
         */
        $flights = Flight::with(['airline', 'origin', 'destination'])
            ->whereHas('origin', fn ($q) => $q->where('code', $originCode))
            ->whereHas('destination', fn ($q) => $q->where('code', $destinationCode))
            ->get()
            ->map(function ($flight) {
                return [
                    'type' => 'flight',
                    'id' => $flight->id,
                    'flight_number' => $flight->flight_number,
                    'airline' => $flight->airline?->code,
                    'origin' => $flight->origin?->code,
                    'destination' => $flight->destination?->code,
                    'departure' => $flight->departure,
                    'arrival' => $flight->arrival,
                    'price' => $flight->price,
                ];
            });

        return response()->json([
            'success' => true,
            'route' => $validated['iata'],
            'data' => $trains->merge($flights)->values(),
        ]);
    }

    /**
     * Transport details (train or flight)
     */
    public function details(string $uid, Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:train,flight'],
        ]);

        if ($validated['type'] === 'train') {

            $train = Train::with(['origin', 'destination', 'wagons'])
                ->where('code',$uid)->first();

            if (!$train) {
                return response()->json([
                    'success' => false,
                    'message' => 'Train not found',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'type' => 'train',
                'data' => [
                    'id' => $train->id,
                    'code' => $train->code,
                    'name' => $train->name,
                    'iata_code' => $train->iata_code,
                    'origin' => $train->origin?->code,
                    'destination' => $train->destination?->code,
                    'departure_time' => $train->departure_time,
                    'arrival_time' => $train->arrival_time,
                    'base_price' => $train->base_price,
                    'wagons' => $train->wagons->map(fn ($wagon) => [
                        'id' => $wagon->id,
                        'type' => $wagon->type ?? null,
                        'seat_count' => $wagon->seat_count ?? null,
                        'price_multiplier' => $wagon->price_multiplier ?? null,
                    ]),
                ],
            ]);
        }

        /**
         * FLIGHT DETAILS
         */
        $flight = Flight::with(['airline', 'origin', 'destination'])
            ->where('flight_number',$uid)->first();

        if (!$flight) {
            return response()->json([
                'success' => false,
                'message' => 'Flight not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'type' => 'flight',
            'data' => [
                'id' => $flight->id,
                'flight_number' => $flight->flight_number,
                'airline' => $flight->airline?->name,
                'origin' => $flight->origin?->code,
                'destination' => $flight->destination?->code,
                'departure' => $flight->departure,
                'arrival' => $flight->arrival,
                'price' => $flight->price,
                'seats_available' => $flight->seats_available,
                'aircraft_type' => $flight->aircraft_type,
            ],
        ]);
    }
}