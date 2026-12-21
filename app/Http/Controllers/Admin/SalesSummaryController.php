<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Booking;
use App\Models\Refund;

class SalesSummaryController extends Controller
{
    public function index()
    {
        // Tickets sold: only currently paid bookings.
        $ticketsSoldQuery = Booking::query()
            ->selectRaw('COALESCE(SUM(quantity), 0)')
            ->whereColumn('bookings.event_id', 'events.id')
            ->where('bookings.payment_status', 'paid');

        $grossRevenueQuery = Booking::query()
            ->selectRaw(
                'COALESCE( SUM(COALESCE(total_amount_paise,ROUND(total_amount * 100))), 0)')
            ->whereColumn('bookings.event_id', 'events.id')
            ->whereIn('bookings.payment_status', ['paid', 'refunded']);

        $refundedAmountQuery = Refund::query()
            ->join('bookings', 'bookings.id', '=', 'refunds.booking_id')
            ->selectRaw(
                'COALESCE(SUM(ROUND(refunds.amount * 100)), 0)'
            )
            ->whereColumn('bookings.event_id', 'events.id')
            ->where('refunds.status', 'processed');

       
        $events = Event::query()
            ->select('events.*')
            ->selectSub($ticketsSoldQuery, 'tickets_sold')
            ->selectSub($grossRevenueQuery, 'gross_revenue_paise')
            ->selectSub($refundedAmountQuery, 'refunded_amount_paise')
            ->orderByDesc('events.event_date')
            ->paginate(15);

        $ticketsSold = (int) Booking::query()
            ->where('payment_status', 'paid')
            ->sum('quantity');

        $grossRevenuePaise = (int) Booking::query()
            ->whereIn('payment_status', ['paid', 'refunded'])
            ->selectRaw(
                'COALESCE(
                    SUM(
                        COALESCE(
                            total_amount_paise,
                            ROUND(total_amount * 100)
                        )
                    ), 0
                ) as total'
            )
            ->value('total');

        $refundedAmountPaise = (int) Refund::query()
            ->where('status', 'processed')
            ->selectRaw(
                'COALESCE(SUM(ROUND(amount * 100)), 0) as total'
            )
            ->value('total');

        $netRevenuePaise = $grossRevenuePaise - $refundedAmountPaise;

        $totals = [
            'tickets_sold' => $ticketsSold,
            'gross_revenue_paise' => $grossRevenuePaise,
            'refunded_amount_paise' => $refundedAmountPaise,
            'net_revenue_paise' => $netRevenuePaise,
        ];

        
        return view('admin.sales.index', compact('events', 'totals'));
    }
}
