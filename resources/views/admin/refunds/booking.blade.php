@extends('admin.layouts.app')

@section('title', 'Initiate Refund')

@section('content')

<div class="max-w-3xl mx-auto p-6">

    <div class="bg-slate-900 border border-white/10 rounded-2xl p-8">

        <h1 class="text-2xl font-bold text-white mb-6">
            Initiate Booking Refund
        </h1>

        @if($errors->any())
            <div class="bg-red-500/10 text-red-400 p-4 rounded-lg mb-5">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="space-y-4 text-gray-300 mb-8">

            <p>Customer:
                <strong class="text-white">
                    {{ $booking->user->name ?? 'N/A' }}
                </strong>
            </p>

            <p>Event:
                <strong class="text-white">
                    {{ $booking->event->title ?? 'N/A' }}
                </strong>
            </p>

            <p>Booking Reference:
                <strong class="text-white">
                    {{ $booking->booking_reference }}
                </strong>
            </p>

            <p>Original Amount:
                <strong class="text-white">
                    ₹{{ number_format($booking->total_amount, 2) }}
                </strong>
            </p>

            <p>Remaining Refundable:
                <strong class="text-green-400">
                    ₹{{ number_format($remainingAmount, 2) }}
                </strong>
            </p>

        </div>

        @if($remainingAmount > 0 && $booking->payment_status === 'paid')

            <form action="{{ route('admin.refunds.store', $booking->id) }}"
                  method="POST">

                @csrf

                <div class="mb-5">

                    <label class="block text-gray-300 mb-2">
                        Refund Amount (INR)
                    </label>

                    <input type="number" name="amount" min="0.01" max="{{ $remainingAmount }}" step="0.01"
                        value="{{ old('amount', $remainingAmount) }}" required class="w-full bg-slate-800 border border-white/10 rounded-lg p-3 text-white">

                </div>

                <div class="mb-6">

                    <label class="block text-gray-300 mb-2">
                        Refund Reason
                    </label>

                    <textarea name="reason" rows="4"  maxlength="1000"
                        required class="w-full bg-slate-800 border border-white/10 rounded-lg p text-white"
                    >{{ old('reason') }}</textarea>

                </div>

                <button type="submit" onclick="return confirm('Confirm actual Razorpay refund?')"class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold" >
                    Process Refund
                </button>

            </form>

        @else

            <p class="text-yellow-400">
                This booking has no remaining refundable balance.
            </p>

        @endif

    </div>

</div>

@endsection