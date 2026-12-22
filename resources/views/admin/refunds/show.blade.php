@extends('admin.layouts.app')

@section('title', 'Refund Details')

@section('content')

<div class="p-6 max-w-6xl mx-auto">

    <div class="flex justify-between items-center mb-8">

        <div>
            <h1 class="text-3xl font-bold text-white">
                Refund Details
            </h1>

            <p class="text-gray-400 mt-2">
                Refund #{{ $refund->id }}
            </p>
        </div>

        <a href="{{ route('admin.refunds.index') }}"
           class="bg-slate-700 text-white px-5 py-3 rounded-lg">
            Back
        </a>

    </div>

    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/30 text-green-400 p-4 rounded-lg mb-5">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-lg mb-5">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-lg mb-5">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Booking Details --}}

        <div class="bg-slate-900 border border-white/10 rounded-xl p-6">

            <h2 class="text-xl font-semibold text-white mb-6">
                Booking Information
            </h2>

            <div class="space-y-4 text-gray-300">

                <p>
                    Customer:
                    <strong class="text-white">
                        {{ $booking->user->name ?? 'N/A' }}
                    </strong>
                </p>

                <p>
                    Event:
                    <strong class="text-white">
                        {{ $booking->event->title ?? 'N/A' }}
                    </strong>
                </p>

                <p>
                    Booking Reference:
                    <strong class="text-white">
                        {{ $booking->booking_reference }}
                    </strong>
                </p>

                <p>
                    Total Amount:
                    <strong class="text-white">
                        ₹{{ number_format($booking->total_amount, 2) }}
                    </strong>
                </p>

                <p>
                    Payment Status:
                    <strong class="text-white">
                        {{ ucfirst($booking->payment_status) }}
                    </strong>
                </p>

                <p class="break-all">
                    Razorpay Payment ID:
                    <strong class="text-white">
                        {{ $booking->razorpay_payment_id }}
                    </strong>
                </p>

            </div>

        </div>

        {{-- Refund Details --}}

        <div class="bg-slate-900 border border-white/10 rounded-xl p-6">

            <h2 class="text-xl font-semibold text-white mb-6">
                Refund Information
            </h2>

            <div class="space-y-4 text-gray-300">

                <p>
                    Refund ID:
                    <strong class="text-white">
                        #{{ $refund->id }}
                    </strong>
                </p>

                <p>
                    Amount:
                    <strong class="text-white">
                        ₹{{ number_format($refund->amount, 2) }}
                    </strong>
                </p>

                <p>
                    Status:
                    <strong class="text-white">
                        {{ ucfirst($refund->status) }}
                    </strong>
                </p>

                <p>
                    Razorpay Refund ID:
                    <strong class="text-white">
                        {{ $refund->razorpay_refund_id ?? 'Not available' }}
                    </strong>
                </p>

                <p>
                    Reason:
                    {{ $refund->reason }}
                </p>

                @if($refund->failure_reason)
                    <p class="text-red-400">
                        Failure: {{ $refund->failure_reason }}
                    </p>
                @endif

                <p>
                    Processed At:
                    {{ $refund->processed_at?->format('d M Y h:i A') ?? 'Awaiting confirmation' }}
                </p>

            </div>

        </div>

    </div>

    {{-- New Refund Form --}}

    <div class="bg-slate-900 border border-white/10 rounded-xl p-6 mt-6">

        <h2 class="text-xl font-semibold text-white mb-3">
            Issue New Refund
        </h2>

        <p class="text-gray-400 mb-5">
            Remaining refundable amount:
            <strong class="text-green-400">
                ₹{{ number_format($remainingAmount, 2) }}
            </strong>
        </p>

        @if($remainingAmount > 0 && $booking->payment_status === 'paid')

            <form action="{{ route('admin.refunds.store', $booking->id) }}"
                  method="POST">

                @csrf

                <div class="mb-5">

                    <label class="block text-gray-300 mb-2">
                        Refund Amount (INR)
                    </label>

                    <input type="number" name="amount" min="0.01" max="{{ $remainingAmount }}" step="0.01" required
                        value="{{ old('amount') }}" class="w-full bg-slate-800 border border-white/10 rounded-lg p-3 text-white">

                </div>

                <div class="mb-5">

                    <label class="block text-gray-300 mb-2">
                        Refund Reason
                    </label>

                    <textarea name="reason" rows="4" required maxlength="1000" class="w-full bg-slate-800 border border-white/10 rounded-lg p-3 text-white"
                    >{{ old('reason') }}</textarea>

                </div>

                <button
                    type="submit"
                    onclick="return confirm('Are you sure you want to initiate this refund through Razorpay?')"
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold"
                >
                    Initiate Razorpay Refund
                </button>

            </form>

        @else

            <p class="text-yellow-400">
                No refundable amount available or booking is not eligible.
            </p>

        @endif

    </div>

</div>

@endsection