<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\DuitkuService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(protected DuitkuService $duitku) {}

    /**
     * POST /api/payments
     * Initiate a Duitku payment for an unpaid order.
     */
    public function initiate(Request $request)
    {
        $request->validate([
            'order_id'       => 'required|exists:orders,id',
            'payment_method' => 'required|string',
            'return_url'     => 'required|url',
        ]);

        // TODO: verify order belongs to requesting user, status = unpaid
        $order = Order::findOrFail($request->input('order_id'));

        $merchantOrderId = 'PAY-' . $order->id . '-' . time();

        $result = $this->duitku->createTransaction(
            merchantOrderId: $merchantOrderId,
            amount:          (int) $order->total_amount,
            productDetails:  "Payment for {$order->order_number}",
            email:           $request->user()->email,
            paymentMethod:   $request->input('payment_method'),
            returnUrl:       $request->input('return_url'),
        );

        // Persist pending payment record
        $payment = Payment::create([
            'order_id'           => $order->id,
            'merchant_order_id'  => $merchantOrderId,
            'duitku_reference'   => $result['reference'] ?? null,
            'payment_method_code'=> $request->input('payment_method'),
            'amount'             => $order->total_amount,
            'status'             => 'pending',
            'va_number'          => $result['vaNumber'] ?? null,
            'expired_at'         => now()->addDay(),
        ]);

        return response()->json(['payment' => $payment, 'duitku' => $result], 201);
    }

    /**
     * POST /api/payments/callback  (PUBLIC – no auth:sanctum)
     * Called server-to-server by Duitku.
     */
    public function callback(Request $request)
    {
        $payload = $request->all();

        // Signature validation – MUST be done before processing
        if (! $this->duitku->verifyCallbackSignature($payload)) {
            return response()->json(['message' => 'Invalid signature.'], 400);
        }

        $payment = Payment::where('merchant_order_id', $payload['merchantOrderId'])->first();

        if (! $payment) {
            return response()->json(['message' => 'Payment not found.'], 404);
        }

        // TODO: map Duitku result codes to our status enum
        $status = $payload['resultCode'] === '00' ? 'success' : 'failed';

        $payment->update([
            'status'               => $status,
            'duitku_reference'     => $payload['reference'] ?? $payment->duitku_reference,
            'paid_at'              => $status === 'success' ? now() : null,
            'raw_callback_payload' => $payload,
        ]);

        // TODO: if success, update order payment_status → paid, notify buyer/sellers

        return response()->json(['status' => 'OK']);
    }

    /**
     * GET /api/payments/{order}
     */
    public function show(Order $order)
    {
        return response()->json($order->payment);
    }
}
