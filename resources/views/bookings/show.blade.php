
@extends('layouts.app')

@section('title', 'Booking Confirmation - Eventify')

@section('content')

@php
    $ticketType = $booking->ticketType;

    $totalAmount = $booking->total_amount_paise !== null
        ? $booking->total_amount_paise / 100
        : (float) $booking->total_amount;

    $unitPrice = $ticketType
        ? $ticketType->price_paise / 100
        : ($booking->quantity > 0 ? $totalAmount / $booking->quantity : 0);
@endphp

<div class="max-w-3xl mx-auto px-6 py-20">

    <div class="bg-slate-900 border border-white/10 rounded-3xl p-8 md:p-12">

        {{-- Confirmation Header --}}

        <div class="text-center">

            <div class="text-6xl">🎟️</div>

            <h1 class="text-3xl font-bold mt-6">

                {{ $booking->payment_status === 'paid'
                    ? 'Booking Confirmed!'
                    : 'Booking Created!' }}

            </h1>

            <p class="text-slate-400 mt-3">
                Your booking reference has been generated successfully.
            </p>

            <div class="bg-violet-500/10 border border-violet-500/30 rounded-xl p-5 mt-8">

                <p class="text-slate-400 text-sm">
                    Booking Reference
                </p>

                <h2 class="text-2xl font-bold text-violet-400 mt-2">
                    {{ $booking->booking_reference }}
                </h2>

            </div>

        </div>

        <div class="border-t border-white/10 my-8"></div>

        {{-- Booking Details --}}

        <h2 class="text-xl font-bold mb-6">Booking Details</h2>

        <div class="space-y-5">

            <div class="flex justify-between gap-4">
                <span class="text-slate-400">Booking ID</span>
                <span class="font-semibold">#{{ $booking->id }}</span>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-slate-400">Event</span>
                <span class="text-right font-semibold">
                    {{ $booking->event->title }}
                </span>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-slate-400">Date</span>
                <span>
                    {{ $booking->event->event_date->format('d M Y') }}
                </span>
            </div>

            {{-- Ticket Type --}}

            <div class="flex justify-between gap-4">
                <span class="text-slate-400">Ticket Type</span>

                <span class="font-semibold text-violet-400">
                    {{ $ticketType?->name ?? 'Legacy Ticket' }}
                </span>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-slate-400">Price Per Ticket</span>

                <span>
                    ₹{{ number_format($unitPrice, 2) }}
                </span>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-slate-400">Quantity</span>

                <span>{{ $booking->quantity }}</span>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-slate-400">Total Amount</span>

                <span class="font-bold text-violet-400">
                    ₹{{ number_format($totalAmount, 2) }}
                </span>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-slate-400">Booking Status</span>

                <span class="{{ $booking->status === 'confirmed'
                    ? 'text-green-400'
                    : 'text-yellow-400' }}">

                    {{ ucfirst($booking->status) }}

                </span>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-slate-400">Payment Status</span>

                <span class="{{ $booking->payment_status === 'paid'
                    ? 'text-green-400'
                    : 'text-yellow-400' }}">

                    {{ ucfirst($booking->payment_status) }}

                </span>
            </div>

            @if($booking->razorpay_payment_id)

                <div class="flex justify-between gap-4">

                    <span class="text-slate-400">Payment ID</span>

                    <span class="text-right text-sm break-all">
                        {{ $booking->razorpay_payment_id }}
                    </span>

                </div>

            @endif

            @if($booking->expires_at && $booking->payment_status !== 'paid')

                <div class="flex justify-between gap-4">

                    <span class="text-slate-400">Booking Expires</span>

                    <span class="text-yellow-400">
                        {{ $booking->expires_at->format('d M Y, h:i A') }}
                    </span>

                </div>

            @endif

        </div>

        {{-- Pending Payment --}}

        @if(
            $booking->payment_status !== 'paid' &&
            $booking->status === 'pending' &&
            (!$booking->expires_at || $booking->expires_at->isFuture())
        )

            <div class="mt-8 p-4 rounded-xl bg-yellow-500/10 text-yellow-300 text-sm">

                Your booking is pending payment. Please complete your payment to confirm your tickets.

            </div>

            <button
                type="button" id="payNowBtn"
                class="w-full mt-6 bg-violet-600 hover:bg-violet-700 py-4 rounded-xl font-bold text-white transition disabled:opacity-50">Pay Now ₹{{ number_format($totalAmount, 2) }}

            </button>

        @elseif(
            $booking->payment_status !== 'paid' &&
            $booking->expires_at &&
            $booking->expires_at->isPast()
        )

            <div class="mt-8 p-4 rounded-xl bg-red-500/10 text-red-400">

                This booking has expired. Please create a new booking.

            </div>

        @endif

        {{-- Navigation --}}

        <div class="flex flex-col sm:flex-row gap-4 mt-8">

            <a href="{{ route('bookings.index') }}"
               class="flex-1 text-center bg-violet-600 hover:bg-violet-700 py-4 rounded-xl">

                My Bookings

            </a>

            <a href="{{ route('events.index') }}"
               class="flex-1 text-center border border-white/20 py-4 rounded-xl">

                Explore Events

            </a>

        </div>

    </div>

</div>

@endsection

{{-- Existing Razorpay Integration --}}

@if(
    $booking->payment_status !== 'paid' &&
    $booking->status === 'pending' &&
    (!$booking->expires_at || $booking->expires_at->isFuture())
)

@push('scripts')

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const button = document.getElementById('payNowBtn');

    if (!button) {
        return;
    }

    button.addEventListener('click', async function () {

        button.disabled = true;
        button.innerText = 'Processing...';

        try {

            const response = await fetch(
                "{{ route('payment.create-order') }}",
                {
                    method: "POST",

                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Accept": "application/json"
                    },

                    body: JSON.stringify({
                        booking_id: {{ $booking->id }}
                    })
                }
            );

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Order creation failed');
            }

            const options = {

                key: data.key,

                amount: data.amount,

                currency: data.currency,

                name: "Eventify",

                description: "{{ $ticketType?->name ?? 'Event Ticket' }}",

                order_id: data.order_id,

                handler: async function (payment) {

                    button.innerText = 'Verifying Payment...';

                    try {

                        const verifyResponse = await fetch(
                            "{{ route('payment.verify') }}",
                            {
                                method: "POST",

                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                    "Accept": "application/json"
                                },

                                body: JSON.stringify({

                                    booking_id: data.booking_id,

                                    razorpay_order_id: payment.razorpay_order_id,

                                    razorpay_payment_id: payment.razorpay_payment_id,

                                    razorpay_signature: payment.razorpay_signature

                                })
                            }
                        );

                        const result = await verifyResponse.json();

                        if (!verifyResponse.ok || !result.success) {

                            throw new Error(
                                result.message || 'Payment verification failed'
                            );

                        }

                        button.innerText = 'Payment Successful!';

                        alert('Payment successful!');

                        if (result.redirect_url) {

                            window.location.href = result.redirect_url;

                        } else {

                            window.location.reload();

                        }

                    } catch (error) {

                        alert(error.message);

                        button.disabled = false;
                        button.innerText = 'Retry Payment';

                    }

                },

                theme: {
                    color: "#7c3aed"
                },

                modal: {

                    ondismiss: function () {

                        button.disabled = false;
                        button.innerText = 'Pay Now';

                    }

                }

            };

            const checkout = new Razorpay(options);

            checkout.on('payment.failed', function (response) {

                alert(
                    response.error.description ||
                    'Payment failed. Please try again.'
                );

                button.disabled = false;
                button.innerText = 'Retry Payment';

            });

            checkout.open();

        } catch (error) {

            console.error(error);

            alert(error.message);

            button.disabled = false;
            button.innerText = 'Retry Payment';

        }

    });

});

</script>

@endpush

@endif
