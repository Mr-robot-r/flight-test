<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Flight;
use Illuminate\Http\Request;

class FlightController extends Controller
{
    /**
     * GET /api/flights/search
     *
     * ?origin=THR
     * &destination=IST
     * &date=2026-06-20
     */
    public function search(Request $request)
    {
        $validated = $request->validate([
            'origin' => ['required', 'string'],
            'destination' => ['required', 'string'],
            'date' => ['required', 'date'],
        ]);

        $flights = Flight::query()
            ->with([
                'airline:id,name,alias,code',
                'origin:id,name,code',
                'destination:id,name,code',
            ])
            ->whereHas('origin', function ($query) use ($validated) {
                $query->where('code', $validated['origin']);
            })
            ->whereHas('destination', function ($query) use ($validated) {
                $query->where('code', $validated['destination']);
            })
            ->whereDate('departure', $validated['date'])
            ->orderBy('departure')
            ->get();

        return response()->json([
            'success' => true,
            'count' => $flights->count(),
            'data' => $flights->map(function ($flight) {
                return [
                    'id' => $flight->id,
                    'flight_number' => $flight->flight_number,

                    'airline' => [
                        'code' => $flight->airline?->code,
                        'name' => $flight->airline?->name,
                        'alias' => $flight->airline?->alias,
                    ],

                    'origin' => [
                        'code' => $flight->origin?->code,
                        'name' => $flight->origin?->name,
                    ],

                    'destination' => [
                        'code' => $flight->destination?->code,
                        'name' => $flight->destination?->name,
                    ],

                    'departure' => $flight->departure?->format('Y-m-d H:i:s'),
                    'arrival' => $flight->arrival?->format('Y-m-d H:i:s'),
                    'price' => $flight->price,
                    'seats_available' => $flight->seats_available,
                    'aircraft_type' => $flight->aircraft_type,
                ];
            }),
        ]);
    }
}