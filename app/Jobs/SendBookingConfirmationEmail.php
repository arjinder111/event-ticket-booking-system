<?php

namespace App\Jobs;

use App\Mail\BookingConfirmationMail;
use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Throwable;

class SendBookingConfirmationEmail implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;

    public int $timeout = 60;

    public int $uniqueFor = 86400;

    public function __construct(public int $bookingId)
    {
    }

    public function uniqueId(): string
    {
        return 'booking-confirmation-' . $this->bookingId;
    }

    public function backoff(): array
    {
        return [10, 30, 60, 120];
    }

    public function handle(): void
    {
        $booking = Booking::with(['user','event','ticketType','tickets'])->find($this->bookingId);

        if (!$booking) {
            Log::warning('Booking email skipped: booking not found.', [
                'booking_id' => $this->bookingId,
            ]);

            return;
        }

            if ($booking->payment_status !== 'paid') {
            return;
        }

            
            if ($booking->confirmation_email_sent_at !== null) {
                return;
            }

            if (!$booking->user || !$booking->user->email) {
            Log::warning('Booking email skipped: customer email missing.', [
                'booking_id' => $booking->id,
            ]);

            return;
            }

        
                if ($booking->tickets->count() !== (int) $booking->quantity) {
                    throw new RuntimeException(
                        'Booking tickets are not generated completely. Email will retry.'
                    );
                }

        Mail::mailer('smtp')
        ->to($booking->user->email)
        ->send(new BookingConfirmationMail($booking));

       
        Booking::whereKey($booking->id)
            ->whereNull('confirmation_email_sent_at')
            ->update([
                'confirmation_email_sent_at' => now(),
            ]);

            Log::info('Booking confirmation email sent.', [
                'booking_id' => $booking->id,
                'email' => $booking->user->email,
            ]);
    }

            public function failed(Throwable $exception): void
            {
                Log::error('Booking confirmation email job failed.', [
                    'booking_id' => $this->bookingId,
                    'error' => $exception->getMessage(),
                ]);
            }
}

