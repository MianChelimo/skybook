<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Booking;
use App\Models\Flight;
use Illuminate\Support\Facades\DB;

class PaymentExpiryService
{
    public function __construct(
        private DarajaService $daraja
    ) {}

    public function expirePayment(int $paymentId): bool
    {
        // Find the payment
        $payment = Payment::find($paymentId);

        if (
            !$payment ||
            $payment->status !== 'pending' ||
            !$payment->expires_at ||
            $payment->expires_at->isFuture() ||
            !$payment->checkout_request_id
        ) {
            return false;
        }

        // Ask Safaricom for the transaction status
        try {
            $response = $this->daraja->queryStkPush(
                $payment->checkout_request_id
            );
        } catch (\Throwable $e) {
            report($e);

            // Do not cancel if Safaricom cannot be reached
            return false;
        }

        // Read Safaricom's response
        $responseCode = (string) ($response['ResponseCode'] ?? '');

        $resultCode = isset($response['ResultCode'])
            ? (string) $response['ResultCode']
            : null;

        $resultDescription = $response['ResultDesc']
            ?? 'No transaction result received';

        // Wait if Safaricom has not returned a conclusive result
        if (
            $responseCode !== '0' ||
            $resultCode === null ||
            $resultCode === '4999'
        ) {
            return false;
        }

        // Only process the result if the payment is still pending
        return DB::transaction(function () use (
            $payment,
            $resultCode,
            $resultDescription
        ) {

            // Lock the payment
            $lockedPayment = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->first();

            if (
                !$lockedPayment ||
                $lockedPayment->status !== 'pending' ||
                !$lockedPayment->expires_at ||
                $lockedPayment->expires_at->isFuture()
            ) {
                return false;
            }

            // Lock the related booking
            $booking = Booking::whereKey($lockedPayment->booking_id)
                ->lockForUpdate()
                ->first();

            if (!$booking || $booking->payment_status !== 'unpaid') {
                return false;
            }

            // If payment was successful
            if ($resultCode === '0') {

                $lockedPayment->update([
                    'status' => 'paid',
                    'result_code' => $resultCode,
                    'result_description' => $resultDescription,
                ]);

                $booking->update([
                    'payment_status' => 'paid',
                    'booking_status' => 'confirmed',
                ]);

                return true;
            }

            // Only automatically release seats for confirmed
            // cancellation and timeout results
            if (!in_array($resultCode, ['1032', '1037'], true)) {
                return false;
            }

            // Load passengers and their reserved seats
            $booking->load('bookingPassengers.seat');

            $releasedSeats = 0;

            foreach ($booking->bookingPassengers as $passenger) {
                $seat = $passenger->seat;

                if ($seat && !$seat->is_available) {
                    $seat->update([
                        'is_available' => true,
                    ]);

                    $releasedSeats++;
                }
            }

            // Restore the available seat count
            if ($releasedSeats > 0) {
                Flight::whereKey($booking->flight_id)
                    ->increment('available_seats', $releasedSeats);
            }

            // Mark payment as failed
            $lockedPayment->update([
                'status' => 'failed',
                'result_code' => $resultCode,
                'result_description' => $resultDescription,
            ]);

            // Cancel the booking
            $booking->update([
                'booking_status' => 'cancelled',
                'payment_status' => 'failed',
            ]);

            return true;
        });
    }
}
