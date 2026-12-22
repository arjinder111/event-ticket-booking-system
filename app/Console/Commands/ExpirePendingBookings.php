<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use App\Models\Event;

class ExpirePendingBookings extends Command
{
    protected $signature = 'bookings:expire';

    protected $description = 'Expire unpaid bookings and release tickets';

    public function handle()
    {
        Booking::where('status', 'pending')
            ->where('payment_status', 'unpaid')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->select('id')
            ->chunkById(100, function ($bookings) {

                foreach ($bookings as $item) {

                    DB::transaction(function () use ($item) {

                        $booking = Booking::where('id', $item->id)
                            ->lockForUpdate()
                            ->first();

                        if (!$booking ||$booking->status !== 'pending' || $booking->payment_status !== 'unpaid' || !$booking->expires_at || !$booking->expires_at->isPast()) {
                            return;
                        }

                        $event = Event::where('id', $booking->event_id)->lockForUpdate()->first();

                        if ($event) {
                            $event->increment('available_tickets',$booking->quantity);
                        }

                        $booking->update([
                            'status' => 'expired',
                        ]);
                    });
                }
            });

        $this->info('Expired bookings processed successfully.');

        return self::SUCCESS;
    }
}
