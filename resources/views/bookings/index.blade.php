
@extends('user.layouts.app')

@section('title', 'My Bookings - Eventify')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-16">

    <h1 class="text-4xl font-bold">My Bookings</h1>

    <p class="text-slate-400 mt-3">
        Manage and track your event ticket bookings.
    </p>

    <div class="mt-10 space-y-5">

        @forelse($bookings as $booking)

            @php
                $totalAmount = $booking->total_amount_paise !== null
                    ? $booking->total_amount_paise / 100
                    : (float) $booking->total_amount;

                $ticketTypeName = $booking->ticketType?->name
                    ?? 'Legacy Ticket';
            @endphp

            <div class="bg-slate-900 border border-white/10 rounded-2xl p-6">

                <div class="flex flex-col md:flex-row justify-between gap-5">

                    <div>

                        <h2 class="text-xl font-bold">
                            {{ $booking->event->title }}
                        </h2>

                        <p class="text-slate-400 mt-3">
                            📅 {{ $booking->event->event_date->format('d M Y') }}
                        </p>

                        <p class="text-violet-400 font-semibold mt-3">
                            🎟️ Ticket Type: {{ $ticketTypeName }}
                        </p>

                        <p class="text-slate-400 mt-2">
                            Quantity: {{ $booking->quantity }} Tickets
                        </p>

                        @if($booking->ticketType)
                            <p class="text-slate-400 mt-2">
                                Price Per Ticket:
                                ₹{{ number_format($booking->ticketType->price_paise / 100, 2) }}
                            </p>
                        @endif

                        <p class="text-slate-400 mt-2">
                            Reference: {{ $booking->booking_reference }}
                        </p>

                    </div>

                    <div class="md:text-right">

                        <p class="text-2xl font-bold text-violet-400">
                            ₹{{ number_format($totalAmount, 2) }}
                        </p>

                        <p class="text-sm text-slate-400 mt-2">
                            {{ ucfirst($booking->status) }} /
                            {{ ucfirst($booking->payment_status) }}
                        </p>

                        @if(
                            $booking->payment_status !== 'paid' &&
                            $booking->status === 'pending' &&
                            (!$booking->expires_at || $booking->expires_at->isFuture())
                        )

                            <span class="inline-block mt-3 text-xs text-yellow-400">
                                Payment Pending
                            </span>

                        @endif

                        <a href="{{ route('bookings.show', $booking) }}"
                           class="inline-block mt-4 bg-violet-600 hover:bg-violet-700 px-5 py-3 rounded-lg">

                            View Booking

                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="bg-slate-900 rounded-2xl p-16 text-center">

                <h2 class="text-2xl font-bold">No Bookings Yet</h2>

                <p class="text-slate-400 mt-3">
                    Start exploring events and book your tickets.
                </p>

                <a href="{{ route('events.index') }}"
                   class="inline-block mt-6 bg-violet-600 px-7 py-3 rounded-xl">

                    Explore Events

                </a>

            </div>

        @endforelse

    </div>

    <div class="mt-10">
        {{ $bookings->links() }}
    </div>

</div>

@endsection
