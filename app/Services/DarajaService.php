<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class DarajaService
{
    public function getAccessToken(): string
    {
        $baseUrl = config('services.daraja.base_url');

        $response = Http::withBasicAuth(
            config('services.daraja.consumer_key'),
            config('services.daraja.consumer_secret')
        )
        ->acceptJson()
        ->get(rtrim($baseUrl, '/') . '/oauth/v1/generate', [
            'grant_type' => 'client_credentials',
        ]);

        if (!$response->successful()) {
            throw new RuntimeException(
                'Daraja authentication failed. HTTP status: ' . $response->status()
            );
        }

        $token = $response->json('access_token');

        if (!$token) {
            throw new RuntimeException(
                'Safaricom did not return an access token.'
            );
        }

        return $token;
    }


    
    public function sendStkPush(
    string $phoneNumber,
    int $amount,
    string $accountReference,
    string $callbackUrl
    ): array {

    $shortcode = config('services.daraja.shortcode');
    $passkey = config('services.daraja.passkey');

    // Generate the transaction timestamp
    $timestamp = now()->format('YmdHis');

    // Generate the STK Push password
    $password = base64_encode(
        $shortcode . $passkey . $timestamp
    );

    // Prepare the payment request
    $response = Http::withToken($this->getAccessToken())
        ->acceptJson()
        ->timeout(30)
        ->post(
            rtrim(config('services.daraja.base_url'), '/') .
            '/mpesa/stkpush/v1/processrequest',
            [
                'BusinessShortCode' => $shortcode,
                'Password' => $password,
                'Timestamp' => $timestamp,
                'TransactionType' => 'CustomerPayBillOnline',
                'Amount' => $amount,
                'PartyA' => $phoneNumber,
                'PartyB' => $shortcode,
                'PhoneNumber' => $phoneNumber,
                'CallBackURL' => $callbackUrl,
                'AccountReference' => $accountReference,
                'TransactionDesc' => 'SkyBook trip',
            ]
        );

    if (!$response->successful()) {
        throw new \RuntimeException(
            'STK Push request failed. HTTP status: ' .
            $response->status()
        );
    }
    $data = $response->json() ?? [];

if (
    ($data['ResponseCode'] ?? null) !== '0' ||
    empty($data['CheckoutRequestID']) ||
    empty($data['MerchantRequestID'])
) {
    throw new RuntimeException(
        $data['ResponseDescription'] ?? 'Invalid STK Push response from Safaricom.'
    );
}

return $data;
    
 }

    
public function queryStkPush(string $checkoutRequestID): array
{
    $shortcode = config('services.daraja.shortcode');
    $passkey = config('services.daraja.passkey');

    // Generate the transaction timestamp
    $timestamp = now()->format('YmdHis');

    // Generate the STK Push password
    $password = base64_encode(
        $shortcode . $passkey . $timestamp
    );

    // Send the status query to Safaricom
    $response = Http::withToken($this->getAccessToken())
        ->acceptJson()
        ->timeout(30)
        ->post(
            rtrim(config('services.daraja.base_url'), '/') .
            '/mpesa/stkpushquery/v1/query',
            [
                'BusinessShortCode' => $shortcode,
                'Password' => $password,
                'Timestamp' => $timestamp,
                'CheckoutRequestID' => $checkoutRequestID,
            ]
        );

    if (!$response->successful()) {
        throw new RuntimeException(
            'STK Push query failed. HTTP status: ' .
            $response->status()
        );
    }

    return $response->json() ?? [];
}

}