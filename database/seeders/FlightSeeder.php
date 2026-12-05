<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Flight;
use Illuminate\Support\Facades\DB;

class FlightSeeder extends Seeder
{
    public function run(): void
    {
        $flights = [
            [
                'flight_number' => 'SB101',
                'airline' => 'SkyBook Airways',
                'origin' => 'Nairobi',
                'destination' => 'Mombasa',
                'departure_time' => '2026-12-10 08:00:00',
                'arrival_time' => '2026-12-10 09:15:00',
                'price' => 7,
                'available_seats' => 50,
            ],

            [
                'flight_number' => 'SB711',
                'airline' => 'SkyBook Airways',
                'origin' => 'Nairobi',
                'destination' => 'Mombasa',
                'departure_time' => '2026-12-10 12:00:00',
                'arrival_time' => '2026-12-10 13:15:00',
                'price' => 7,
                'available_seats' => 50,
            ],
            [
                'flight_number' => 'SB102',
                'airline' => 'SkyBook Airways',
                'origin' => 'Nairobi',
                'destination' => 'Kisumu',
                'departure_time' => '2026-12-10 10:30:00',
                'arrival_time' => '2026-12-10 11:20:00',
                'price' => 4500,
                'available_seats' => 50,
            ],
            [
                'flight_number' => 'SB103',
                'airline' => 'SkyBook Airways',
                'origin' => 'Nairobi',
                'destination' => 'Eldoret',
                'departure_time' => '2026-12-11 08:00:00',
                'arrival_time' => '2026-12-11 08:50:00',
                'price' => 5200,
                'available_seats' => 50,
            ],
            [
                'flight_number' => 'SB104',
                'airline' => 'SkyBook Airways',
                'origin' => 'Mombasa',
                'destination' => 'Nairobi',
                'departure_time' => '2026-12-11 14:00:00',
                'arrival_time' => '2026-12-11 15:15:00',
                'price' => 6200,
                'available_seats' => 50,
            ],
            [
                'flight_number' => 'SB105',
                'airline' => 'SkyBook Airways',
                'origin' => 'Nairobi',
                'destination' => 'Malindi',
                'departure_time' => '2026-12-12 09:00:00',
                'arrival_time' => '2026-12-12 10:10:00',
                'price' => 6800,
                'available_seats' => 50,
            ],
            [
                'flight_number' => 'SB106',
                'airline' => 'SkyBook Airways',
                'origin' => 'Nairobi',
                'destination' => 'Ukunda',
                'departure_time' => '2026-12-12 13:00:00',
                'arrival_time' => '2026-12-12 14:20:00',
                'price' => 7500,
                'available_seats' => 50,
            ],
            [
                'flight_number' => 'SB201',
                'airline' => 'SkyBook Airways',
                'origin' => 'Nairobi',
                'destination' => 'Kampala',
                'departure_time' => '2026-12-13 08:00:00',
                'arrival_time' => '2026-12-13 09:15:00',
                'price' => 14500,
                'available_seats' => 50,
            ],
            [
                'flight_number' => 'SB202',
                'airline' => 'SkyBook Airways',
                'origin' => 'Nairobi',
                'destination' => 'Entebbe',
                'departure_time' => '2026-12-13 11:00:00',
                'arrival_time' => '2026-12-13 12:15:00',
                'price' => 15500,
                'available_seats' => 50,
            ],
            [
                'flight_number' => 'SB203',
                'airline' => 'SkyBook Airways',
                'origin' => 'Nairobi',
                'destination' => 'Dar es Salaam',
                'departure_time' => '2026-12-14 09:00:00',
                'arrival_time' => '2026-12-14 10:30:00',
                'price' => 18000,
                'available_seats' => 50,
            ],
            [
                'flight_number' => 'SB204',
                'airline' => 'SkyBook Airways',
                'origin' => 'Nairobi',
                'destination' => 'Zanzibar',
                'departure_time' => '2026-12-14 13:00:00',
                'arrival_time' => '2026-12-14 14:40:00',
                'price' => 21000,
                'available_seats' => 50,
            ],
            [
                'flight_number' => 'SB205',
                'airline' => 'SkyBook Airways',
                'origin' => 'Nairobi',
                'destination' => 'Kigali',
                'departure_time' => '2026-12-15 08:30:00',
                'arrival_time' => '2026-12-15 10:00:00',
                'price' => 19500,
                'available_seats' => 50,
            ],
            [
                'flight_number' => 'SB301',
                'airline' => 'SkyBook Airways',
                'origin' => 'Nairobi',
                'destination' => 'Addis Ababa',
                'departure_time' => '2026-12-16 09:00:00',
                'arrival_time' => '2026-12-16 11:00:00',
                'price' => 28000,
                'available_seats' => 50,
            ],
            [
                'flight_number' => 'SB302',
                'airline' => 'SkyBook Airways',
                'origin' => 'Nairobi',
                'destination' => 'Johannesburg',
                'departure_time' => '2026-12-16 14:00:00',
                'arrival_time' => '2026-12-16 18:30:00',
                'price' => 42000,
                'available_seats' => 50,
            ],
            [
                'flight_number' => 'SB303',
                'airline' => 'SkyBook Airways',
                'origin' => 'Nairobi',
                'destination' => 'Lagos',
                'departure_time' => '2026-12-17 08:00:00',
                'arrival_time' => '2026-12-17 12:30:00',
                'price' => 45000,
                'available_seats' => 50,
            ],
            [
                'flight_number' => 'SB304',
                'airline' => 'SkyBook Airways',
                'origin' => 'Nairobi',
                'destination' => 'Cairo',
                'departure_time' => '2026-12-17 14:00:00',
                'arrival_time' => '2026-12-17 19:00:00',
                'price' => 48000,
                'available_seats' => 50,
            ],
            [
                'flight_number' => 'SB401',
                'airline' => 'SkyBook Airways',
                'origin' => 'Nairobi',
                'destination' => 'Dubai',
                'departure_time' => '2026-12-18 09:00:00',
                'arrival_time' => '2026-12-18 14:00:00',
                'price' => 55000,
                'available_seats' => 50,
            ],
            [
                'flight_number' => 'SB402',
                'airline' => 'SkyBook Airways',
                'origin' => 'Nairobi',
                'destination' => 'Doha',
                'departure_time' => '2026-12-18 16:00:00',
                'arrival_time' => '2026-12-18 21:00:00',
                'price' => 58000,
                'available_seats' => 50,
            ],
            [
                'flight_number' => 'SB403',
                'airline' => 'SkyBook Airways',
                'origin' => 'Nairobi',
                'destination' => 'Mumbai',
                'departure_time' => '2026-12-19 08:00:00',
                'arrival_time' => '2026-12-19 15:00:00',
                'price' => 65000,
                'available_seats' => 50,
            ],
            [
                'flight_number' => 'SB501',
                'airline' => 'SkyBook Airways',
                'origin' => 'Nairobi',
                'destination' => 'London',
                'departure_time' => '2026-12-20 09:00:00',
                'arrival_time' => '2026-12-20 17:00:00',
                'price' => 95000,
                'available_seats' => 50,
            ],
            [
                'flight_number' => 'SB502',
                'airline' => 'SkyBook Airways',
                'origin' => 'Nairobi',
                'destination' => 'Paris',
                'departure_time' => '2026-12-21 10:00:00',
                'arrival_time' => '2026-12-21 18:00:00',
                'price' => 90000,
                'available_seats' => 50,
            ],
        ];

       foreach ($flights as $flight) {

    // Create or update the flight
    $flightRecord = Flight::updateOrCreate(
        ['flight_number' => $flight['flight_number']],
        $flight
    );

    // Get the base flight price
    $basePrice = $flight['price'];

    // Define the travel classes and their multipliers
    $fares = [
        'economy' => 1,
        'business' => 1.8,
        'first_class' => 2.5,
    ];

    foreach ($fares as $travelClass => $multiplier) {

        $farePrice = $basePrice * $multiplier;

        $existingFare = DB::table('flight_fares')
            ->where('flight_id', $flightRecord->id)
            ->where('travel_class', $travelClass)
            ->exists();

        if ($existingFare) {

            // Update existing fare
            DB::table('flight_fares')
                ->where('flight_id', $flightRecord->id)
                ->where('travel_class', $travelClass)
                ->update([
                    'price' => $farePrice,
                    'updated_at' => now(),
                ]);

        } else {

            // Create missing fare
            DB::table('flight_fares')->insert([
                'flight_id' => $flightRecord->id,
                'travel_class' => $travelClass,
                'price' => $farePrice,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
    }
}
