<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Refund;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;
use Throwable;
use App\Models\Booking;

class RefundController extends Controller
{
    public function index()
    {
            $refunds = Refund::with([
                'booking.user',
                'booking.event',
                'admin'
            ])->latest()->paginate(15);

            $totalRefunds = Refund::count();

                $pendingRefunds = Refund::where(
                    'status', 'pending'
                )->count();

            $processedRefunds = Refund::where(
            'status', 'processed'
            )->count();

            $failedRefunds = Refund::where(
                'status', 'failed'
            )->count();

             $totalAmount = Refund::where(
            'status', 'processed'
            )->sum('amount');

            $eligibleBookings = Booking::with(['user', 'event'])
            ->where('payment_status', 'paid')
            ->whereNotNull('razorpay_payment_id')
            ->latest()
            ->paginate(10, ['*'], 'bookings_page');

            return view('admin.refunds.index', compact('refunds','totalRefunds','pendingRefunds','processedRefunds','failedRefunds','totalAmount','eligibleBookings'));
    }

    public function show($id)
    {
        $refund = Refund::with(['booking.user','booking.event','admin'])->findOrFail($id);

        $booking = $refund->booking;

            $refundedAmount = $booking->refunds()->whereIn('status', ['pending', 'processed'])->sum('amount');

        $remainingAmount = max(0,(float) $booking->total_amount - (float) $refundedAmount);

        return view('admin.refunds.show', compact('refund','booking','remainingAmount'));
    }

    public function store(Request $request, $bookingId)
    {
        $validated = $request->validate([
            'amount' => ['required','numeric','gt:0','decimal:0,2'],
            'reason' => ['required','string','max:1000']
        ]);

        $refund = null;

        try {
            $refund = DB::transaction(function () use ($validated,$bookingId) {
                $booking = Booking::whereKey($bookingId)->lockForUpdate()->firstOrFail();
                if ($booking->payment_status !== 'paid' || empty($booking->razorpay_payment_id)
                ) {
                    throw new \RuntimeException(
                        'Only successfully paid bookings can be refunded.'
                    );
                }

                $alreadyRefunded = $booking->refunds()->whereIn('status', ['pending', 'processed'])->sum('amount');

                    $remaining = round((float) $booking->total_amount -(float) $alreadyRefunded,2);

                    $amount = round((float) $validated['amount'], 2);

                    if ($amount > $remaining || $remaining <= 0) {
                        throw new \RuntimeException(
                            'Refund amount exceeds the remaining refundable amount.'
                        );
                    }

                    return Refund::create([
                        'booking_id' => $booking->id,

                        'processed_by' => Auth::id(),

                        'amount' => $amount,

                        'status' => 'pending',
                        'reason' => $validated['reason'],
                    ]);
            });

        } catch (Throwable $e) {
            return back()->withErrors([
                'amount' => $e->getMessage()
            ])->withInput();
        }

        // Call Razorpay after creating the pending refund record.

        try {
            $api = new Api(
                config('services.razorpay.key'),
                config('services.razorpay.secret')
            );

            $payment = $api->payment->fetch(
                $refund->booking->razorpay_payment_id
            );

            if ($payment->status !== 'captured') {
                throw new \RuntimeException(
                    'Razorpay payment is not captured.'
                );
            }

                $response = $payment->refund([
                    'amount' => (int) round(
                        (float) $refund->amount * 100
                    ),
                    'notes' => [
                        'refund_record_id' => (string) $refund->id,
                        'booking_id' => (string) $refund->booking_id,
                    ],
                ]);

            $refundStatus = $response->status;

            $refund->update([
                'razorpay_refund_id' => $response->id,
                'status' => in_array(
                    $refundStatus,
                    ['processed', 'pending', 'failed'],
                    true
                ) ? $refundStatus : 'pending','processed_at' => $refundStatus === 'processed'? now(): null]);

            $this->updateBookingRefundStatus($refund);

            return redirect()
                ->route('admin.refunds.show', $refund->id)
                ->with('success', 'Refund request submitted to Razorpay.');

        } catch (Throwable $e) {

            Log::error('Razorpay refund error', ['refund_id' => $refund->id,'error' => $e->getMessage()]);

            $refund->update(['failure_reason' => $e->getMessage()]);

            return redirect()->route('admin.refunds.show', $refund->id)->with('error','Refund could not be confirmed. Check Razorpay dashboard before retrying');
        }
    }

    private function updateBookingRefundStatus(Refund $refund): void
    {
        $booking = $refund->booking;

            $processedAmount = $booking->refunds()
                ->where('status', 'processed')
                ->sum('amount');

        if (round((float) $processedAmount, 2) >=round((float) $booking->total_amount, 2)
        ) {
            $booking->update([
                'payment_status' => 'refunded',
            ]);
        }
    }

    public function booking($id)
    {
        $booking = Booking::with(['user', 'event', 'refunds'])
            ->findOrFail($id);

            $alreadyRefunded = $booking->refunds()
            ->whereIn('status', ['pending', 'processed'])
            ->sum('amount');



            
            $remainingAmount = max(
                0,
                (float) $booking->total_amount - (float) $alreadyRefunded
            );

        return view('admin.refunds.booking', compact(
            'booking',
            'remainingAmount'
        ));
    }
}
