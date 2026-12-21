
@extends('layouts.app')

@section('title', 'Book Tickets - Eventify')

@section('content')

@php
    $ticketTypes = $event->ticketTypes;

    $availableTicketTypes = $ticketTypes->filter(function ($ticket) {
        return (int) $ticket->available_quantity > 0;
    });

    $selectedTicketType = $availableTicketTypes->firstWhere(
        'id',
        (int) old('ticket_type_id')
    ) ?? $availableTicketTypes->first();

    $maxQuantity = $selectedTicketType
        ? min(
            10,
            (int) $selectedTicketType->available_quantity,
            (int) $selectedTicketType->max_per_order
        )
        : 0;

    $initialQuantity = $selectedTicketType
        ? min(max(1, (int) old('quantity', 1)), $maxQuantity)
        : 1;
@endphp

<div class="max-w-5xl mx-auto px-6 py-16">

    <a href="{{ route('events.show', $event) }}"
       class="text-violet-400">← Back to Event</a>

    <h1 class="text-4xl font-bold mt-8">Book Your Tickets</h1>

    <div class="grid md:grid-cols-2 gap-10 mt-10">

        {{-- Event Details --}}

        <div class="bg-slate-900 border border-white/10 rounded-2xl overflow-hidden">

            <img src="{{ $event->image ?: 'https://placehold.co/800x500/1e1b4b/ffffff?text=Eventify' }}"
                 class="w-full h-64 object-cover"
                 alt="{{ $event->title }}">

            <div class="p-7">

                <h2 class="text-2xl font-bold">
                    {{ $event->title }}
                </h2>

                <p class="text-slate-400 mt-4">
                    📅 {{ $event->event_date->format('d M Y, h:i A') }}
                </p>

                <p class="text-slate-400 mt-3">
                    📍 {{ $event->venue }}, {{ $event->city }}
                </p>

                <p class="text-violet-400 text-2xl font-bold mt-6">
                    ₹<span id="selectedTicketPrice">
                        {{ $selectedTicketType
                            ? number_format($selectedTicketType->price_paise / 100, 2)
                            : '0.00' }}
                    </span>

                    <span class="text-sm text-slate-400">/ ticket</span>
                </p>

                <div class="border-t border-white/10 mt-6 pt-5">

                    <h3 class="font-bold mb-3">Ticket Availability</h3>

                    @forelse($ticketTypes as $ticket)

                        <div class="flex justify-between items-center py-2">

                            <span class="text-slate-300">
                                {{ $ticket->name }}
                            </span>

                            <span class="text-sm {{ $ticket->available_quantity > 0
                                ? 'text-green-400'
                                : 'text-red-400' }}">

                                {{ $ticket->available_quantity > 0
                                    ? $ticket->available_quantity . ' Available'
                                    : 'Sold Out' }}

                            </span>

                        </div>

                    @empty

                        <p class="text-red-400">
                            No ticket types found for this event.
                        </p>

                    @endforelse

                </div>

            </div>

        </div>

        {{-- Booking Form --}}

        <div class="bg-slate-900 border border-white/10 rounded-2xl p-8">

            <h2 class="text-2xl font-bold">Booking Summary</h2>

            <form method="POST" action="{{ route('bookings.store') }}" class="mt-8" id="bookingForm">

                @csrf

                <input type="hidden" name="event_id" value="{{ $event->id }}">

                {{-- Ticket Type --}}

                <label class="block text-slate-300 mb-3">
                    Select Ticket Type
                </label>

                <select name="ticket_type_id" id="ticket_type_id" required
                        class="w-full bg-slate-800 border border-white/10 rounded-xl p-4 text-white"
                        @disabled($availableTicketTypes->isEmpty())>

                    @forelse($availableTicketTypes as $ticket)

                        <option value="{{ $ticket->id }}" data-price="{{ $ticket->price_paise }}" data-available="{{ $ticket->available_quantity }}" data-max="{{ $ticket->max_per_order }}"
                                @selected((string) old('ticket_type_id', $selectedTicketType?->id) === (string) $ticket->id)>

                            {{ $ticket->name }}
                            - ₹{{ number_format($ticket->price_paise / 100, 2) }}

                        </option>

                    @empty

                        <option value="">
                            No tickets available
                        </option>

                    @endforelse

                </select>

                @error('ticket_type_id')
                    <p class="text-red-400 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror

                {{-- Quantity --}}

                <label class="block text-slate-300 mt-6 mb-3">
                    Select Ticket Quantity
                </label>

                <input type="number" name="quantity" id="quantity" value="{{ $initialQuantity }}" min="1" max="{{ $maxQuantity }}" required class="w-full bg-slate-800 border border-white/10 rounded-xl p-4 text-white" @disabled(!$selectedTicketType)>

                @error('quantity')
                    <p class="text-red-400 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror

                {{-- Total --}}

                <div class="mt-8 border-t border-white/10 pt-6">

                    <div class="flex justify-between text-slate-400">

                        <span>Ticket Price</span>

                        <span id="ticketPriceDisplay">
                            ₹{{ $selectedTicketType
                                ? number_format($selectedTicketType->price_paise / 100, 2)
                                : '0.00' }}
                        </span>

                    </div>

                    <div class="flex justify-between mt-4">

                        <span class="text-slate-400">Quantity</span>

                        <span id="quantityDisplay">
                            {{ $initialQuantity }}
                        </span>

                    </div>

                    <div class="flex justify-between mt-6 text-xl font-bold">

                        <span>Total Amount</span>

                        <span class="text-violet-400" id="totalAmount">
                            ₹{{ $selectedTicketType
                                ? number_format(
                                    ($selectedTicketType->price_paise * $initialQuantity) / 100,
                                    2
                                )
                                : '0.00' }}
                        </span>

                    </div>

                </div>

                <button type="submit" id="bookingButton" class="w-full mt-8 bg-violet-600 hover:bg-violet-700 py-4 rounded-xl font-bold disabled:opacity-50" @disabled(!$selectedTicketType)>
                    Confirm Booking
                </button>

                <p class="text-xs text-slate-500 text-center mt-5">
                    Your booking will be held for 15 minutes while you complete payment.
                </p>

            </form>

        </div>

    </div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const ticketSelect = document.getElementById('ticket_type_id');
    const quantityInput = document.getElementById('quantity');

    const quantityDisplay = document.getElementById('quantityDisplay');
    const totalAmount = document.getElementById('totalAmount');
    const ticketPriceDisplay = document.getElementById('ticketPriceDisplay');
    const selectedTicketPrice = document.getElementById('selectedTicketPrice');
    const bookingButton = document.getElementById('bookingButton');

    const formatter = new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR'
    });

    function updateSummary() {

        const option = ticketSelect.options[ticketSelect.selectedIndex];

        if (!option || !option.value) {

            quantityInput.disabled = true;
            bookingButton.disabled = true;

            return;
        }

        const pricePaise = Number(option.dataset.price);
        const available = Number(option.dataset.available);
        const maxOrder = Number(option.dataset.max);

        const maximum = Math.min(10, available, maxOrder);

        quantityInput.disabled = maximum < 1;
        bookingButton.disabled = maximum < 1;

        if (maximum < 1) {
            return;
        }

        let quantity = parseInt(quantityInput.value, 10);

        if (!Number.isInteger(quantity) || quantity < 1) {
            quantity = 1;
        }

        quantity = Math.min(quantity, maximum);

        quantityInput.min = 1;
        quantityInput.max = maximum;
        quantityInput.value = quantity;

        const price = pricePaise / 100;
        const total = (pricePaise * quantity) / 100;

        selectedTicketPrice.textContent = price.toFixed(2);

        ticketPriceDisplay.textContent = formatter.format(price);

        quantityDisplay.textContent = quantity;

        totalAmount.textContent = formatter.format(total);
    }

    ticketSelect.addEventListener('change', updateSummary);

    quantityInput.addEventListener('input', updateSummary);
    quantityInput.addEventListener('change', updateSummary);

    updateSummary();

});

</script>

@endsection
