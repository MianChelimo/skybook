<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Flight;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\FlightSeat;
use App\Services\DarajaService;
use Illuminate\Support\Facades\Log;
use App\Models\BookingPassenger;
use App\Models\Payment;

class BookingController extends Controller
{
    // Display the booking form
    public function create(Flight $flight)
    {

        // get seats that have not been booked
        $availableSeats=$flight->seats()
            ->where('is_available',true)
            ->OrderBy('seat_number')
            ->get();
         // get the fare for each class
            $fares=$flight->fares()
            ->get()
            ->keyBy('travel_class')
            ->map(function ($fare) {
                return $fare->price;
            });
            // Display the passenger details form

    // Make sure the flight can still be booked
    if ($flight->departure_time <= now() || $flight->available_seats <= 0) {
        return redirect()
            ->route('flights.search')
            ->with('error', 'This flight is no longer available for booking.');
    }

        return view('bookings.create', compact('flight', 'availableSeats', 'fares'));
    }

            // Save passenger details temporarily and proceed to seat selection
public function storePassengers(Request $request, Flight $flight)
{
    $validated = $request->validate([
        'passengers' => 'required|integer|min:1|max:9',

        'passengers_data' => 'required|array|min:1|max:9',

        'passengers_data.*.first_name' => 'required|string|max:100',

        'passengers_data.*.last_name' => 'required|string|max:100',

        'passengers_data.*.travel_class' => 'required|in:economy,business,first_class',
    ]);

    // Make sure the number of passenger records matches the selected count
    if (count($validated['passengers_data']) != $validated['passengers']) {
        throw ValidationException::withMessages([
            'passengers' => 'Please provide details for every passenger.',
        ]);
    }

    // Store passenger information in the session
    session([
        'skybook.booking.' . $flight->id . '.passengers' => $validated['passengers_data'],
    ]);

    return redirect()->route('bookings.seats', $flight);
    // Display the seat selection page
     
}   
    public function seats(Flight $flight)
    {
        // Retrieve passenger details from the session
        $passengers = session(
            'skybook.booking.' . $flight->id . '.passengers'
        );

        // Redirect if passenger details have not been entered
        if (!$passengers) {
            return redirect()
                ->route('bookings.create', $flight)
                ->with('error', 'Please enter passenger details first.');
        }

        // Retrieve all seats belonging to this flight
        $seats = $flight->seats()
            ->orderBy('seat_number')
            ->get();

        return view('bookings.seats', compact(
            'flight',
            'passengers',
            'seats'
        ));
    }

    // Save selected seats and proceed to booking summary
    public function storeSeats(Request $request, Flight $flight)
    {
        $passengers = session(
            'skybook.booking.' . $flight->id . '.passengers'
        );

        if (!$passengers) {
            return redirect()->route('bookings.create', $flight);
        }

        $validated = $request->validate([
            'passengers_data' => 'required|array',
            'passengers_data.*.flight_seat_id' => 'required|integer|distinct|exists:flight_seats,id',
        ]);

        if (count($validated['passengers_data']) !== count($passengers)) {
            throw ValidationException::withMessages([
                'passengers_data' => 'Please select a seat for every passenger.',
            ]);
        }

        foreach ($passengers as $index => $passenger) {

            $seatId = $validated['passengers_data'][$index]['flight_seat_id'] ?? null;

            $seat = FlightSeat::where('flight_id', $flight->id)
                ->find($seatId);

            if (
                !$seat ||
                !$seat->is_available ||
                $seat->travel_class !== $passenger['travel_class']
            ) {
                throw ValidationException::withMessages([
                    'passengers_data' => 'One or more selected seats are unavailable or do not match the travel class.',
                ]);
            }
        }

        session([
            'skybook.booking.' . $flight->id . '.seats' =>
                collect($validated['passengers_data'])
                    ->mapWithKeys(fn ($data, $index) => [
                        $index => $data['flight_seat_id']
                    ])
                    ->all()
        ]);

        return redirect()->route('bookings.summary', $flight);
    }

    // Display booking summary
public function summary(Flight $flight)
{
    $sessionKey = 'skybook.booking.' . $flight->id;

    $passengers = session($sessionKey . '.passengers');
    $selectedSeats = session($sessionKey . '.seats');

    if (!$passengers || !$selectedSeats) {
        return redirect()
            ->route('bookings.create', $flight)
            ->with('error', 'Please complete passenger and seat selection first.');
    }

    $summaryPassengers = [];
    $totalPrice = 0;

    foreach ($passengers as $index => $passenger) {

        $seatId = $selectedSeats[$index] ?? null;

        $seat = $flight->seats()
            ->where('id', $seatId)
            ->where('is_available', true)
            ->first();

        if (!$seat || $seat->travel_class !== $passenger['travel_class']) {
            return redirect()
                ->route('bookings.seats', $flight)
                ->with('error', 'One or more selected seats are no longer available.');
        }

        $fare = $flight->fares()
            ->where('travel_class', $passenger['travel_class'])
            ->first();

        if (!$fare) {
            abort(500, 'Fare information is missing for this travel class.');
        }

        $summaryPassengers[] = [
            'first_name' => $passenger['first_name'],
            'last_name' => $passenger['last_name'],
            'travel_class' => $passenger['travel_class'],
            'seat_number' => $seat->seat_number,
            'price' => $fare->price,
        ];

        $totalPrice += (float) $fare->price;
    }

    return view('bookings.summary', compact(
        'flight',
        'summaryPassengers',
        'totalPrice'
    ));
}
      // Create a pending booking and reserve the selected seats
public function initiatePayment(Request $request, Flight $flight)
{
    $validated = $request->validate([
        'phone_number' => [
            'required',
            'regex:/^(?:2547\d{8}|2541\d{8}|07\d{8}|01\d{8})$/',
        ],
    ]);

    // Convert the phone number to Safaricom's required format
    $phoneNumber = $validated['phone_number'];

    if (str_starts_with($phoneNumber, '0')) {
        $phoneNumber = '254' . substr($phoneNumber, 1);
    }

    $sessionKey = 'skybook.booking.' . $flight->id;

    $passengers = session($sessionKey . '.passengers');
    $selectedSeats = session($sessionKey . '.seats');

    if (!$passengers || !$selectedSeats) {
        return redirect()
            ->route('bookings.create', $flight)
            ->with('error', 'Please complete your passenger and seat selection first.');
    }

    if (count($passengers) !== count($selectedSeats)) {
        return redirect()
            ->route('bookings.seats', $flight)
            ->with('error', 'Please select a seat for every passenger.');
    }

    // We'll create the booking and reserve seats together
    $result = DB::transaction(function () use (
        $flight,
        $passengers,
        $selectedSeats,
        $phoneNumber
    ) {
        $flight = Flight::whereKey($flight->id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($flight->departure_time <= now()) {
            throw ValidationException::withMessages([
                'phone_number' => 'This flight is no longer available.',
            ]);
        }

        $seatIds = array_values($selectedSeats);

        $seats = FlightSeat::where('flight_id', $flight->id)
            ->whereIn('id', $seatIds)
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        if ($seats->count() !== count($passengers)) {
            throw ValidationException::withMessages([
                'phone_number' => 'Some selected seats are invalid.',
            ]);
        }

        $fares = $flight->fares()->get()->keyBy('travel_class');

        $totalPrice = 0;

        foreach ($passengers as $index => $passenger) {
            $seatId = $selectedSeats[$index] ?? null;
            $seat = $seats->get($seatId);

            if (
                !$seat ||
                !$seat->is_available ||
                $seat->travel_class !== $passenger['travel_class']
            ) {
                throw ValidationException::withMessages([
                    'phone_number' => 'A selected seat is no longer available or does not match its travel class.',
                ]);
            }

            $fare = $fares->get($passenger['travel_class']);

            if (!$fare) {
                throw ValidationException::withMessages([
                    'phone_number' => 'Fare information is missing for a selected travel class.',
                ]);
            }

            $totalPrice += (float) $fare->price;
        }

        if (count($passengers) > $flight->available_seats) {
            throw ValidationException::withMessages([
                'phone_number' => 'There are not enough available seats.',
            ]);
        }

        // Create the booking
        $booking = Booking::create([
           'user_id' => auth()->check() ? auth()->id() : null,
            'flight_id' => $flight->id,
            'booking_reference' => 'SB-' . strtoupper(Str::random(8)),
            'passengers' => count($passengers),
            'total_price' => $totalPrice,
            'booking_status' => 'pending',
            'payment_status' => 'unpaid',
        ]);

        // Save passenger names and their selected seats
        foreach ($passengers as $index => $passenger) {
            BookingPassenger::create([
                'booking_id' => $booking->id,
                'flight_seat_id' => $selectedSeats[$index],
                'first_name' => $passenger['first_name'],
                'last_name' => $passenger['last_name'],
            ]);

            // Mark each selected seat as unavailable
            $seats->get($selectedSeats[$index])
                ->update(['is_available' => false]);
        }

        // Update the remaining seat count
        $flight->decrement('available_seats', count($passengers));

        // Create a pending payment record
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => $totalPrice,
            'phone_number' => $phoneNumber,
            'status' => 'pending',
            'expires_at' => now()->addMinutes(5), // payment expires in 5 minutes
        ]);

        return [
            'booking' => $booking,
            'payment' => $payment,
        ];
    });

   // Send the M-Pesa STK Push request
try {
    $response = app(DarajaService::class)->sendStkPush(
        $phoneNumber,
        (int) round((float) $result['payment']->amount),
        $result['booking']->booking_reference,
        config('services.daraja.callback_url')
    );

    // Check whether Safaricom accepted the STK Push request
    if (($response['ResponseCode'] ?? null) !== '0') {

    Log::warning('Safaricom rejected the STK Push request.', [
        'response' => $response,
    ]);

    $result['payment']->update([
        'status' => 'failed',
        'result_description' => $response['ResponseDescription']
            ?? 'Safaricom rejected the payment request.',
    ]);

    $this->releaseBookingSeats($result['booking']);

    return redirect()
        ->route('bookings.show', $result['booking'])
        ->with('error', 'Safaricom could not initiate your payment. Please try again.');
}
    // Save Safaricom's transaction identifiers
    $result['payment']->update([
        'merchant_request_id' => $response['MerchantRequestID'] ?? null,
        'checkout_request_id' => $response['CheckoutRequestID'] ?? null,
    ]);

    return redirect()
        ->route('bookings.show', $result['booking'])
        ->with('success', 'M-Pesa payment prompt sent. Enter your M-Pesa PIN to complete payment.');

} catch (\Throwable $exception) {

    Log::error('M-Pesa STK Push request encountered an error.', [
        'message' => $exception->getMessage(),
        'booking_id' => $result['booking']->id,
    ]);

    return redirect()
        ->route('bookings.show', $result['booking'])
        ->with('error', 'We could not confirm the payment request. Please check your payment status before trying again.');
}
}


    // Receive payment confirmation from Safaricom
   
public function mpesaCallback(Request $request)
{
    $callback = $request->input('Body.stkCallback');

    if (!$callback) {
        Log::warning('Invalid M-Pesa callback received');

        return response()->json([
            'ResultCode' => 0,
            'ResultDesc' => 'Accepted',
        ]);
    }

    $checkoutRequestID = $callback['CheckoutRequestID'] ?? null;

    if (!$checkoutRequestID) {
        Log::warning('M-Pesa callback missing CheckoutRequestID');

        return response()->json([
            'ResultCode' => 0,
            'ResultDesc' => 'Accepted',
        ]);
    }

    DB::transaction(function () use ($checkoutRequestID, $callback) {

        // Find and lock the payment
        $payment = Payment::where(
            'checkout_request_id',
            $checkoutRequestID
        )
            ->lockForUpdate()
            ->first();

        if (!$payment) {
            Log::warning('M-Pesa callback payment not found.', [
                'checkout_request_id' => $checkoutRequestID,
            ]);

            return;
        }

        $resultCode = (string) ($callback['ResultCode'] ?? '');
        $resultDescription = $callback['ResultDesc']
            ?? 'Unknown payment result';

        // Extract M-Pesa transaction details
        $metadata = collect(
            $callback['CallbackMetadata']['Item'] ?? []
        )->pluck('Value', 'Name');

        // Handle a payment already confirmed by the query service
        if ($payment->status === 'paid') {

            if ($resultCode === '0') {
                $amount = $metadata->get('Amount');

                if (
                    $amount !== null &&
                    (float) $amount === (float) $payment->amount
                ) {
                    $payment->update([
                        'mpesa_receipt_number' =>
                            $metadata->get('MpesaReceiptNumber'),
                        'transaction_date' =>
                            $metadata->get('TransactionDate'),
                        'callback_response' => $callback,
                    ]);
                }
            }

            return;
        }

        // Lock the related booking
        $booking = Booking::whereKey($payment->booking_id)
            ->lockForUpdate()
            ->first();

        if (!$booking) {
            return;
        }

        // Handle successful payment
        if ($resultCode === '0') {

            $amount = $metadata->get('Amount');

            // Verify the payment amount
            if (
                $amount === null ||
                (float) $amount !== (float) $payment->amount
            ) {
                Log::warning('M-Pesa payment amount mismatch.', [
                    'checkout_request_id' => $checkoutRequestID,
                    'expected' => $payment->amount,
                    'received' => $amount,
                ]);

                return;
            }

            // A successful payment received after expiry
            // requires manual reconciliation
            if (
                $payment->status !== 'pending' ||
                ($payment->expires_at && $payment->expires_at->isPast())
            ) {
                $payment->update([
                    'status' => 'late_paid',
                    'result_code' => $resultCode,
                    'result_description' =>
                        'Payment received after booking expiry. Manual review required.',
                    'mpesa_receipt_number' =>
                        $metadata->get('MpesaReceiptNumber'),
                    'transaction_date' =>
                        $metadata->get('TransactionDate'),
                    'callback_response' => $callback,
                ]);

                Log::warning('Late M-Pesa payment requires reconciliation.', [
                    'checkout_request_id' => $checkoutRequestID,
                    'booking_id' => $booking->id,
                ]);

                return;
            }

            if ($booking->payment_status !== 'unpaid') {
                return;
            }

            // Confirm successful payment
            $payment->update([
                'status' => 'paid',
                'result_code' => $resultCode,
                'result_description' => $resultDescription,
                'mpesa_receipt_number' =>
                    $metadata->get('MpesaReceiptNumber'),
                'transaction_date' =>
                    $metadata->get('TransactionDate'),
                'callback_response' => $callback,
            ]);

            $booking->update([
                'payment_status' => 'paid',
                'booking_status' => 'confirmed',
            ]);

            return;
        }

        // Do not process an already completed payment
        if ($payment->status !== 'pending') {
            return;
        }

        // Record failed or cancelled payment
        $payment->update([
            'status' => (
                $payment->expires_at &&
                $payment->expires_at->isPast()
            ) ? 'expired' : 'failed',

            'result_code' => $resultCode,
            'result_description' => $resultDescription,
            'callback_response' => $callback,
        ]);

        // Release reserved seats and cancel the booking
        if ($booking->payment_status === 'unpaid') {
            $this->releaseBookingSeats($booking);
        }
    });

    return response()->json([
        'ResultCode' => 0,
        'ResultDesc' => 'Accepted',
    ]);
}


    // Save a customer's booking
    public function store(Request $request, Flight $flight)
    {
        $validated = $request->validate([
            'passengers' => 'required|integer|min:1|max:9',
        ]);

        $booking = DB::transaction(function () use ($validated, $flight) {

            $flight = Flight::whereKey($flight->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($flight->departure_time <= now()) {
                throw ValidationException::withMessages([
                    'passengers' => 'This flight is no longer available for booking.',
                ]);
            }

            if ($validated['passengers'] > $flight->available_seats) {
                throw ValidationException::withMessages([
                    'passengers' => 'Not enough seats are available for this flight.',
                ]);
            }

            $booking = Booking::create([
                'user_id' => auth()->id(),
                'flight_id' => $flight->id,
                'booking_reference' => 'SB-' . strtoupper(Str::random(8)),
                'passengers' => $validated['passengers'],
                'total_price' => $flight->price * $validated['passengers'],
                'booking_status' => 'pending',
                'payment_status' => 'unpaid',
            ]);

            $flight->decrement('available_seats', $validated['passengers']);

            return $booking;
        });

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Your booking has been created successfully!');
            
    }

    // Display booking details
public function show(Booking $booking)
{
    abort_unless($booking->user_id === auth()->id(), 403);

    $booking->load([
        'flight',
        'payments',
    ]);

    return view('bookings.show', compact('booking'));
}

// Check M-Pesa payment status
public function paymentStatus(Booking $booking)
{
    abort_unless($booking->user_id === auth()->id(), 403);

    $payment = $booking->payments()
        ->latest()
        ->first();

    if (!$payment) {
        return response()->json([
            'status' => 'not_found',
            'message' => 'No payment record found.',
        ], 404);
    }

    return response()->json([
        'status' => $payment->status,
        'booking_status' => $booking->booking_status,
        'payment_status' => $booking->payment_status,
        'receipt_number' => $payment->mpesa_receipt_number,
    ]);
}
    // Release seats when a payment attempt fails
private function releaseBookingSeats(Booking $booking): void
{
    DB::transaction(function () use ($booking) {

        $booking = Booking::whereKey($booking->id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($booking->payment_status !== 'unpaid') {
            return;
        }

        $booking->load('bookingPassengers.seat');

        $releasedSeats = 0;

        foreach ($booking->bookingPassengers as $passenger) {
            $seat = $passenger->seat;

            if ($seat && !$seat->is_available) {
                $seat->update(['is_available' => true]);
                $releasedSeats++;
            }
        }

        if ($releasedSeats > 0) {
            Flight::whereKey($booking->flight_id)
                ->increment('available_seats', $releasedSeats);
        }

        $booking->update([
            'booking_status' => 'cancelled',
            'payment_status' => 'failed',
        ]);
    });
}
}
