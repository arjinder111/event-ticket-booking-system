<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Booking;
use Razorpay\Api\Api;
use App\Models\Ticket;
use Illuminate\Support\Str;
use App\Jobs\SendBookingConfirmationEmail;
use \Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function createOrder(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|integer',
        ]);

        $booking = Booking::where('id', $request->booking_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($booking->payment_status === 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Booking already paid.'
            ], 422);
        }

        // Check booking status
        if ($booking->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Booking is not pending.'
            ], 422);
        }

        // Check booking expiry
        if ($booking->expires_at &&
            now()->greaterThanOrEqualTo($booking->expires_at)) {

            return response()->json([
                'success' => false,
                'message' => 'Booking has expired.'
            ], 422);
        }

        $amount = (int) round($booking->total_amount * 100);

        if ($amount < 100) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid payment amount.'
            ], 422);
        }

        $api = new Api(config('services.razorpay.key'),config('services.razorpay.secret'));

        $order = $api->order->create([
            'receipt' => $booking->booking_reference,
            'amount' => $amount,
            'currency' => 'INR',
        ]);

        $booking->update([
            'razorpay_order_id' => $order['id'],
        ]);

        return response()->json([
            'success' => true,
            'order_id' => $order['id'],
            'amount' => $amount,
            'currency' => 'INR',
            'key' => config('services.razorpay.key'),
            'booking_id' => $booking->id,
        ]);
    }

    
    public function verifyPayment(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|integer',
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        $booking = Booking::where('id', $request->booking_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($booking->razorpay_order_id !== $request->razorpay_order_id) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid order.'
            ], 422);
        }

        // Verify Razorpay signature
        $expectedSignature = hash_hmac(
            'sha256',
            $request->razorpay_order_id . '|' . $request->razorpay_payment_id,
            config('services.razorpay.secret')
        );

        if (!hash_equals($expectedSignature, $request->razorpay_signature)) {
            return response()->json([
                'success' => false,
                'message' => 'Payment signature verification failed.'
            ], 422);
        }

        $api = new Api( config('services.razorpay.key'),config('services.razorpay.secret') );

        try {
            $payment = $api->payment->fetch(
                $request->razorpay_payment_id
            );
        } catch (\Throwable $e) {

            Log::error(
                'Razorpay payment fetch failed',
                [
                    'booking_id' => $booking->id,
                    'error' => $e->getMessage(),
                ]
            );

            return response()->json([
                'success' => false,
                'message' => 'Unable to verify payment with Razorpay.'
            ], 502);
        }

        $expectedAmount = $this->getBookingAmountPaise($booking);

        if (
            $payment['order_id'] !== $booking->razorpay_order_id || $payment['status'] !== 'captured' || (int) $payment['amount'] !== $expectedAmount || $payment['currency'] !== 'INR') {
            return response()->json([
                'success' => false,
                'message' => 'Payment amount, currency or status verification failed.'
            ], 422);
        }

        $result = DB::transaction(function () use (
            $booking,
            $request
        ) {

            $lockedBooking = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();

            // Already handled payment.
            if ($lockedBooking->payment_status === 'paid') {

                if (
                    $lockedBooking->razorpay_payment_id ===
                    $request->razorpay_payment_id
                ) {
                    $this->generateBookingTickets($lockedBooking);

                    return 'already_paid';
                }

                return 'duplicate_payment';
            }

            if ($lockedBooking->status !== 'pending') {
                return 'not_pending';
            }

            if (
                $lockedBooking->expires_at && now()->greaterThanOrEqualTo($lockedBooking->expires_at)
            ) {
                return 'expired';
            }

            if ($lockedBooking->razorpay_order_id !== $request->razorpay_order_id) {
                return 'invalid_order';
            }

            $lockedBooking->update([
                'status' => 'confirmed',
                'payment_status' => 'paid',
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ]);

            $this->generateBookingTickets($lockedBooking);

            return 'paid';
        });

        if ($result === 'expired' || $result === 'duplicate_payment') {

            Log::warning(
                'Razorpay payment requires reconciliation.',
                [
                    'booking_id' => $booking->id,
                    'payment_id' => $request->razorpay_payment_id,
                    'reason' => $result,
                ]
            );

            return response()->json([
                'success' => false,
                'message' => $result === 'expired'
                    ? 'Payment was captured after booking expiry. Refund reconciliation is required.'
                    : 'Another payment already completed this booking. Additional payment requires reconciliation.'
            ], 409);
        }

        if ($result === 'not_pending' || $result === 'invalid_order') {
            return response()->json([
                'success' => false,
                'message' => 'Booking is no longer available for payment.'
            ], 422);
        }
        if (in_array($result, ['paid', 'already_paid'], true)) {

            SendBookingConfirmationEmail::dispatch($booking->id)
                ->afterCommit();

        }
        return response()->json([
            'success' => true,
            'message' => $result === 'already_paid'
                ? 'Payment already verified.'
                : 'Payment successful!'
        ]);
    }



 
    public function webhook(Request $request)
    {
        $webhookSecret = config('services.razorpay.webhook_secret');

        $signature = $request->header('X-Razorpay-Signature');
        $eventId = $request->header('X-Razorpay-Event-Id');

        if (!$webhookSecret || !$signature || !$eventId) {
            return response()->json([
                'success' => false,
                'message' => 'Missing webhook configuration or headers.'
            ], 400);
        }

      
        $expectedSignature = hash_hmac(
            'sha256',
            $request->getContent(),
            $webhookSecret
        );

        if (!hash_equals($expectedSignature, $signature)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid webhook signature.'
            ], 400);
        }

        $payload = json_decode($request->getContent(), true);

        if (!is_array($payload)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid webhook payload.'
            ], 400);
        }

        $eventType = $payload['event'] ?? null;

        $payment = $payload['payload']['payment']['entity'] ?? [];

        
        if (!in_array($eventType, [
            'payment.captured',
            'payment.failed'
        ], true)) {
            return response()->json([
                'success' => true,
                'message' => 'Event ignored.'
            ]);
        }

        $orderId = $payment['order_id'] ?? null;
        $paymentId = $payment['id'] ?? null;
        $amount = $payment['amount'] ?? null;
        $currency = $payment['currency'] ?? null;

        if (!$orderId || !$paymentId || !is_numeric($amount) || !$currency
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid payment payload.'
            ], 400);
        }

        $booking = Booking::where('razorpay_order_id', $orderId)->first();

        if (!$booking) {

            Log::warning(
                'Razorpay webhook received for unknown order.',
                [
                    'event_id' => $eventId,
                    'order_id' => $orderId,
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Booking not found. Event logged for investigation.'
            ]);
        }

        $expectedAmount = $this->getBookingAmountPaise($booking);

        if ((int)$amount !== $expectedAmount ||  strtoupper($currency) !== 'INR') {
            Log::warning(
                'Razorpay webhook amount or currency mismatch.',
                [
                    'booking_id' => $booking->id,
                    'event_id' => $eventId,
                    'payment_id' => $paymentId,
                ]
            );

            return response()->json([
                'success' => false,
                'message' => 'Payment amount or currency mismatch.'
            ], 400);
        }

        if (
            $eventType === 'payment.captured' &&
            ($payment['status'] ?? null) !== 'captured'
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Payment is not captured.'
            ], 400);
        }

        if (
            $eventType === 'payment.failed' &&
            ($payment['status'] ?? null) !== 'failed'
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Payment failure status is invalid.'
            ], 400);
        }

        try {

            $result = DB::transaction(function () use ($eventId,$eventType,$booking,$paymentId
            ) {

                DB::table('razorpay_webhook_events')->insert([
                    'event_id' => $eventId,
                   
                    'event_type' => $eventType,
                        'created_at' => now(),
                        'updated_at' => now(),
                ]);

                $lockedBooking = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();

                
                if ($eventType === 'payment.failed') {
                    return 'failed';
                }

            
                        if ($lockedBooking->payment_status === 'paid') {

                                if (
                                    $lockedBooking->razorpay_payment_id === $paymentId
                                ) {
                                    $this->generateBookingTickets($lockedBooking);

                                return 'already_paid';
                            }

                            return 'duplicate_payment';
                        }
                if (
                    $lockedBooking->status !== 'pending' ||
                    (
                        $lockedBooking->expires_at &&
                        now()->greaterThanOrEqualTo($lockedBooking->expires_at)
                    )
                ) {
                    return 'expired';
                }

                $lockedBooking->update([
                    'status' => 'confirmed',
                    'payment_status' => 'paid',
                    'razorpay_payment_id' => $paymentId,
                ]);

                $this->generateBookingTickets($lockedBooking);

                return 'paid';
            });

        } catch (\Illuminate\Database\QueryException $e) {

        $driverCode = $e->errorInfo[1] ?? null;

        $isDuplicate = (int) $driverCode === 1062 ||
            (string) $e->getCode() === '23505';

        $eventAlreadyExists = DB::table('razorpay_webhook_events')
            ->where('event_id', $eventId)
            ->exists();

        if ($isDuplicate && $eventAlreadyExists) {
            return response()->json([
                'success' => true,
                'message' => 'Duplicate webhook ignored.'
            ]);
        }

        throw $e;
    }

        if (in_array($result, [
            'expired',
            'duplicate_payment'
        ], true)) {

            Log::warning(
                'Captured Razorpay payment needs reconciliation.',
                [
                    'booking_id' => $booking->id,
                    'payment_id' => $paymentId,
                    'event_id' => $eventId,
                    'reason' => $result,
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Payment captured but requires refund/reconciliation.'
            ]);
        }
        
        if (in_array($result, ['paid', 'already_paid'], true)) {

            SendBookingConfirmationEmail::dispatch($booking->id)
                ->afterCommit();

        }

        return response()->json([
            'success' => true,
            'message' => match ($result) {
                'failed' => 'Failed payment event received. Booking remains pending.',
                'already_paid' => 'Payment already processed. No duplicate tickets generated.',
                default => 'Payment webhook processed successfully.',
            }
        ]);
    }

    private function getBookingAmountPaise(Booking $booking): int
    {
        if ($booking->total_amount_paise !== null) {
            return (int) $booking->total_amount_paise;
        }

       
        return (int) round((float) $booking->total_amount * 100);
    }


    private function generateBookingTickets(Booking $booking): void
    {
        $existingCount = $booking->tickets()->count();

        if ($existingCount > $booking->quantity) {
            throw new \RuntimeException(
                'Existing ticket count exceeds booking quantity.'
            );
        }

        for ($i = $existingCount;$i < $booking->quantity;$i++
        ) {

            do {
                $ticketCode = 'EVT-' . strtoupper(
                    \Illuminate\Support\Str::random(12)
                );

                $exists = DB::table('tickets')
                    ->where('ticket_code', $ticketCode)
                    ->exists();

            } while ($exists);

                $booking->tickets()->create([
                    'event_id' => $booking->event_id,
                    'ticket_type_id' => $booking->ticket_type_id,
                    'ticket_code' => $ticketCode,
                    'status' => 'valid',
                ]);
        }
    }




}
