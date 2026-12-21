
@extends('admin.layouts.app')

@section('title', 'Booking Details')

@section('content')

<div class="p-6 max-w-5xl mx-auto">

    <div class="flex justify-between items-center mb-6">

        <div>
            <h1 class="text-2xl font-bold text-white">
                Booking Details
            </h1>
            <p class="text-gray-400 mt-1">
                Complete booking and payment information.
            </p>
        </div>

        <a href="{{ route('admin.bookings.index') }}"
           class="bg-slate-700 hover:bg-slate-600 text-white px-5 py-3 rounded-lg">
            Back to Bookings
        </a>

    </div>

    <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6 space-y-6">

        <div class="flex flex-wrap justify-between gap-4">

            <div>
                <p class="text-gray-400 text-sm">Booking Reference</p>
                <h2 class="text-xl font-bold text-indigo-400">
                    {{ $booking->booking_reference }}
                </h2>
            </div>

            <div>
                <p class="text-gray-400 text-sm">Booking Date</p>
                <h2 class="text-white font-semibold">
                    {{ $booking->created_at?->format('d M Y, h:i A') }}
                </h2>
            </div>

        </div>

        <div class="border-t border-slate-700 pt-5">

            <h3 class="text-lg font-bold text-white mb-4">
                Customer Information
            </h3>

            <div class="grid md:grid-cols-2 gap-5">

                <div>
                    <p class="text-gray-400 text-sm">Customer Name</p>
                    <p class="text-white">
                        {{ $booking->user?->name ?? 'N/A' }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-400 text-sm">Email</p>
                    <p class="text-white">
                        {{ $booking->user?->email ?? 'N/A' }}
                    </p>
                </div>

            </div>

        </div>

        <div class="border-t border-slate-700 pt-5">

            <h3 class="text-lg font-bold text-white mb-4">
                Event Information
            </h3>

            <div class="grid md:grid-cols-2 gap-5">

                <div>
                    <p class="text-gray-400 text-sm">Event Name</p>
                    <p class="text-white">
                        {{ $booking->event?->title ?? 'N/A' }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-400 text-sm">Venue</p>
                    <p class="text-white">
                        {{ $booking->event?->venue ?? 'N/A' }}
                    </p>
                </div>

            </div>

        </div>

        <div class="border-t border-slate-700 pt-5">

            <h3 class="text-lg font-bold text-white mb-4">
                Booking Information
            </h3>

            <div class="grid md:grid-cols-2 gap-5">

                <div>
                    <p class="text-gray-400 text-sm">Ticket Quantity</p>
                    <p class="text-white">
                        {{ $booking->quantity }}
                    </p>
                </div>

                <div>

                    <p class="text-gray-400 text-sm">Total Amount</p>
                    <p class="text-green-400 font-bold text-xl">
                        ₹{{ number_format((float)$booking->total_amount, 2) }}
                    </p>
                </div>

                <div>

                    <p class="text-gray-400 text-sm">Booking Status</p>
                    <p class="text-white">
                        {{ ucfirst($booking->status) }}
                    </p>
                </div>

                <div>

                    <p class="text-gray-400 text-sm">Payment Status</p>
                    <p class="text-white">
                        {{ ucfirst($booking->payment_status) }}
                    </p>
                </div>

            </div>

        </div>

        <div class="border-t border-slate-700 pt-5">

            <h3 class="text-lg font-bold text-white mb-4">
                Razorpay Information
            </h3>

            <div class="space-y-4">

                <div>

                    <p class="text-gray-400 text-sm">Razorpay Order ID</p>
                    <p class="text-white break-all">
                        {{ $booking->razorpay_order_id ?? 'Not Available' }}
                    </p>
                </div>

                <div>
                    
                    <p class="text-gray-400 text-sm">Razorpay Payment ID</p>
                    <p class="text-white break-all">
                        {{ $booking->razorpay_payment_id ?? 'Not Available' }}
                    </p>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection
