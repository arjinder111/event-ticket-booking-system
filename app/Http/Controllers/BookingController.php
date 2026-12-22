<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Booking;
use App\Models\TicketType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['event', 'ticketType'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function create(Event $event)
    {
        $event->load('ticketTypes');

        return view('bookings.create', compact('event'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'ticket_type_id' => ['required', 'exists:ticket_types,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $booking = DB::transaction(function () use ($validated) {

             $event = Event::whereKey($validated['event_id'])
                ->lockForUpdate()
                ->firstOrFail();

                    if ($event->status !== 'published' || $event->event_date < now()) {
                        throw ValidationException::withMessages([
                            'quantity' => 'This event is not available.',
                        ]);
                    }


                $ticketType = TicketType::where('id', $validated['ticket_type_id'])
                    ->where('event_id', $event->id)
                    ->lockForUpdate()
                    ->firstOrFail();

            $quantity = (int) $validated['quantity'];
            if ($quantity > $ticketType->max_per_order) {
                throw ValidationException::withMessages([
                    'quantity' => 'Maximum tickets allowed per order: '
                        . $ticketType->max_per_order,
                ]);
            }

            if ($ticketType->available_quantity < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Not enough tickets available.',
                ]);
            }

            $totalPaise = (int) $ticketType->price_paise * $quantity;



            $ticketType->decrement('available_quantity', $quantity);

            return Booking::create([
                'user_id' => auth()->id(),


                        'event_id' => $event->id,
                        'ticket_type_id' => $ticketType->id,
                            'booking_reference' => 'EVT-' . Str::upper(Str::random(12)),
                            'quantity' => $quantity,
                              'total_amount' => $totalPaise / 100,
                              'total_amount_paise' => $totalPaise,
                                'status' => 'pending',
                                'payment_status' => 'unpaid',
                                'expires_at' => now()->addMinutes(
                                    (int) config('booking.hold_minutes', 15)
                                ),
                        ]);
            });

                return redirect()
                    ->route('bookings.show', $booking)
                    ->with('success', 'Booking has been created successfully.');
    }

    public function show(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);

        $booking->load(['event', 'ticketType']);

        return view('bookings.show', compact('booking'));
    }
}
