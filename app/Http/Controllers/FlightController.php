<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class FlightController extends Controller
{
    public function search(Request $request)
    {
        $request->validate([
            'origin' => ['required', 'string', 'max:100'],
            'destination' => ['required', 'string', 'max:100'],
            'departure_date' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],
            'passengers' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $flights = Flight::query()
            ->where('origin', 'like', '%' . $request->origin . '%')
            ->where('destination', 'like', '%' . $request->destination . '%')
            ->where('available_seats', '>=', $request->passengers)
            ->when($request->filled('departure_date'), function ($query) use ($request) {
                $query->whereDate(
                    'departure_time',
                    $request->departure_date
                );
            })
            ->orderBy('departure_time')
            ->get();

        return view('flights.results', compact('flights'));
    }

   public function available(Request $request)
{
    $request->validate([
        'origin' => ['required', 'string', 'max:100'],
        'destination' => ['required', 'string', 'max:100'],
        'departure_date' => ['required', 'date', 'after_or_equal:today'],
        'departure_time' => ['required', 'date_format:H:i'],
    ]);

    $flights = Flight::query()
        ->where('origin', $request->origin)
        ->where('destination', $request->destination)
        ->whereDate('departure_time', $request->departure_date)
        ->whereTime('departure_time', $request->departure_time)
        ->where('available_seats', '>', 0)
        ->where('departure_time', '>', now())
        ->orderBy('departure_time')
        ->get();

    return view('flights.available', compact('flights'));
}
    public function cities(Request $request)
{
    $field = $request->input('field');
    $search = $request->input('search', '');

    if (!in_array($field, ['origin', 'destination'])) {
        return response()->json([]);
    }

    $otherField = $field === 'origin' ? 'destination' : 'origin';

    $flights = Flight::query()
        ->where('available_seats', '>', 0)
        ->where('departure_time', '>', now())
        ->where($field, 'like', '%' . $search . '%');

    if ($request->filled($otherField)) {
        $flights->where(
            $otherField,
            $request->input($otherField)
        );
    }

    $cities = $flights
        ->select($field)
        ->distinct()
        ->orderBy($field)
        ->pluck($field);

    return response()->json($cities);
}

public function departureCalendar(Request $request)
{
    $request->validate([
        'origin' => ['required', 'string'],
        'destination' => ['required', 'string'],
        'month' => ['required', 'date_format:Y-m'],
    ]);

    $month = \Illuminate\Support\Carbon::createFromFormat(
        'Y-m',
        $request->month
    );

    $start = $month->copy()->startOfMonth();
    $end = $month->copy()->endOfMonth();

    $flights = Flight::query()
        ->where('origin', $request->origin)
        ->where('destination', $request->destination)
        ->where('available_seats', '>', 0)
        ->where('departure_time', '>', now())
        ->whereBetween('departure_time', [$start, $end])
        ->orderBy('departure_time')
        ->get(['departure_time']);

    $availability = $flights
        ->groupBy(function ($flight) {
            return \Illuminate\Support\Carbon::parse(
                $flight->departure_time
            )->format('Y-m-d');
        })
        ->map(function ($flights) {
            return $flights->map(function ($flight) {
                return \Illuminate\Support\Carbon::parse(
                    $flight->departure_time
                )->format('H:i');
            })->values();
        });

    return response()->json($availability);
}
}

