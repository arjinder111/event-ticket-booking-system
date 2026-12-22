@extends('admin.layouts.app')

@section('title', 'Refund Management')

@section('content')

<div class="p-6">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">
            Refund Management
        </h1>

        <p class="text-gray-400 mt-2">
            Manage customer payment refunds.
        </p>
    </div>

    {{-- Statistics --}}

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-5 mb-8">

        <div class="bg-slate-900 p-6 rounded-xl border border-white/10">
            <p class="text-gray-400">Total Refunds</p>
            <h2 class="text-3xl text-white font-bold mt-2">
                {{ $totalRefunds }}
            </h2>
        </div>

        <div class="bg-slate-900 p-6 rounded-xl border border-white/10">
            <p class="text-gray-400">Pending</p>
            <h2 class="text-3xl text-yellow-400 font-bold mt-2">
                {{ $pendingRefunds }}
            </h2>
        </div>

        <div class="bg-slate-900 p-6 rounded-xl border border-white/10">
            <p class="text-gray-400">Processed</p>
            <h2 class="text-3xl text-green-400 font-bold mt-2">
                {{ $processedRefunds }}
            </h2>
        </div>

        <div class="bg-slate-900 p-6 rounded-xl border border-white/10">
            <p class="text-gray-400">Failed</p>
            <h2 class="text-3xl text-red-400 font-bold mt-2">
                {{ $failedRefunds }}
            </h2>
        </div>

        <div class="bg-slate-900 p-6 rounded-xl border border-white/10">
            <p class="text-gray-400">Refunded Amount</p>
            <h2 class="text-2xl text-white font-bold mt-2">
                ₹{{ number_format($totalAmount, 2) }}
            </h2>
        </div>

    </div>

    {{-- Refund Table --}}

    <div class="bg-slate-900 border border-white/10 rounded-xl overflow-hidden">

        <div class="p-6 border-b border-white/10">
            <h2 class="text-xl font-semibold text-white">
                All Refund Records
            </h2>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-slate-800 text-gray-300">

                    <tr>
                        <th class="p-4">Refund ID</th>
                        <th class="p-4">Customer</th>
                        <th class="p-4">Event</th>
                        <th class="p-4">Amount</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Date</th>
                        <th class="p-4">Action</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-white/10 text-gray-300">

                    @forelse($refunds as $refund)

                        <tr class="hover:bg-slate-800">

                            <td class="p-4">
                                #{{ $refund->id }}
                            </td>

                            <td class="p-4">
                                {{ $refund->booking->user->name ?? 'N/A' }}
                            </td>

                            <td class="p-4">
                                {{ $refund->booking->event->title ?? 'N/A' }}
                            </td>

                            <td class="p-4 font-semibold">
                                ₹{{ number_format($refund->amount, 2) }}
                            </td>

                            <td class="p-4">

                                @if($refund->status === 'processed')

                                    <span class="px-3 py-1 rounded-full bg-green-500/10 text-green-400">
                                        Processed
                                    </span>

                                @elseif($refund->status === 'pending')

                                    <span class="px-3 py-1 rounded-full bg-yellow-500/10 text-yellow-400">
                                        Pending
                                    </span>

                                @else

                                    <span class="px-3 py-1 rounded-full bg-red-500/10 text-red-400">
                                        Failed
                                    </span>

                                @endif

                            </td>

                            <td class="p-4">
                                {{ $refund->created_at->format('d M Y') }}
                            </td>

                            <td class="p-4">

                                <a href="{{ route('admin.refunds.show', $refund->id) }}"
                                   class="text-blue-400 hover:text-blue-300 font-semibold">
                                    View Details
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="p-8 text-center text-gray-400">
                                No refund records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="p-5">
            {{ $refunds->links() }}
        </div>
        <div class="bg-slate-900 border border-white/10 rounded-xl mt-8 overflow-hidden">

            <div class="p-6 border-b border-white/10">
                <h2 class="text-xl text-white font-semibold">
                    Eligible Paid Bookings
                </h2>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left text-sm">

                    <thead class="bg-slate-800 text-gray-300">
                        <tr>
                            <th class="p-4">Booking Reference</th>
                            <th class="p-4">Customer</th>
                            <th class="p-4">Event</th>
                            <th class="p-4">Amount</th>
                            <th class="p-4">Action</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-300 divide-y divide-white/10">

                        @forelse($eligibleBookings as $booking)

                            <tr>
                                <td class="p-4">
                                    {{ $booking->booking_reference }}
                                </td>

                                <td class="p-4">
                                    {{ $booking->user->name ?? 'N/A' }}
                                </td>

                                <td class="p-4">
                                    {{ $booking->event->title ?? 'N/A' }}
                                </td>

                                <td class="p-4">
                                    ₹{{ number_format($booking->total_amount, 2) }}
                                </td>

                                <td class="p-4">
                                    <a href="{{ route('admin.refunds.booking', $booking->id) }}"
                                    class="text-blue-400 font-semibold">
                                        Initiate Refund
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-400">
                                    No eligible paid bookings found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="p-5">
                {{ $eligibleBookings->links() }}
            </div>

        </div>

    </div>

</div>

@endsection