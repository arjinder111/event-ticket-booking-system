<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:50',
            'payment_status' => 'nullable|string|max:50',
            'event_id' => 'nullable|integer|exists:events,id',
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ]);

        $query = Booking::with(['user', 'event'])->latest();

        // Search booking reference, customer and event
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('booking_reference', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('event', function ($event) use ($search) {
                        $event->where('title', 'like', "%{$search}%");
                    });
            });
        }

        // Booking status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Payment status filter
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Event filter
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        // Date filters
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $bookings = $query->paginate(10)->withQueryString();

        $events = Event::orderBy('title')->get(['id', 'title']);

        $statuses = Booking::whereNotNull('status')->distinct()->pluck('status');

        $paymentStatuses = Booking::whereNotNull('payment_status')->distinct()->pluck('payment_status');

        return view('admin.bookings.index', compact('bookings','events','statuses','paymentStatuses'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'event']);

        return view('admin.bookings.show', compact('booking'));
    }
}
