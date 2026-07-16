<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * DuitkuService
 *
 * Wraps the Duitku payment gateway API.
 *
 * @see https://docs.duitku.com/api/en/
 */
class DuitkuService
{
    protected string $merchantCode;
    protected string $apiKey;
    protected string $callbackUrl;
    protected string $baseUrl = 'https://api-sandbox.duitku.com/api/merchant'; // switch to live for production

    public function __construct()
    {
        $this->merchantCode = config('services.duitku.merchant_code');
        $this->apiKey       = config('services.duitku.api_key');
        $this->callbackUrl  = config('services.duitku.callback_url');
    }

    /**
     * Create a payment transaction.
     *
     * @param  string  $merchantOrderId Unique order reference from our system
     * @param  int     $amount          Payment amount (integer, IDR)
     * @param  string  $productDetails  Short description shown in payment page
     * @param  string  $email           Buyer's email
     * @param  string  $paymentMethod   e.g. 'VA', 'OV', 'QRIS'
     * @param  string  $returnUrl       Redirect after payment
     */
    public function createTransaction(
        string $merchantOrderId,
        int    $amount,
        string $productDetails,
        string $email,
        string $paymentMethod,
        string $returnUrl,
    ): array {
        $timestamp = now()->timestamp;
        $signature = hash('sha256', $this->merchantCode . $merchantOrderId . $amount . $this->apiKey);

        $payload = [
            'merchantCode'    => $this->merchantCode,
            'paymentAmount'   => $amount,
            'paymentMethod'   => $paymentMethod,
            'merchantOrderId' => $merchantOrderId,
            'productDetails'  => $productDetails,
            'customerVaName'  => $email,
            'email'           => $email,
            'callbackUrl'     => $this->callbackUrl,
            'returnUrl'       => $returnUrl,
            'expiryPeriod'    => 1440, // 24 hours (minutes)
            'signature'       => $signature,
        ];

        $response = Http::post("{$this->baseUrl}/createInvoice", $payload);

        return $response->json() ?? [];
    }

    /**
     * Verify the signature from Duitku's callback payload.
     *
     * Duitku sends:  MD5(merchantCode + amount + merchantOrderId + apiKey)
     */
    public function verifyCallbackSignature(array $payload): bool
    {
        $expected = md5(
            $this->merchantCode .
            $payload['amount'] .
            $payload['merchantOrderId'] .
            $this->apiKey
        );

        return hash_equals($expected, strtolower($payload['signature'] ?? ''));
    }
}
