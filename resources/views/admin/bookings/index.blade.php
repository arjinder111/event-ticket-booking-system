
@extends('admin.layouts.app')

@section('title', 'All Bookings')

@section('content')

<div class="p-6">

    <div class="flex flex-col md:flex-row justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">
                Booking Management
            </h1>

            <p class="text-gray-400 mt-1">
                Manage all customer bookings.
            </p>
        </div>

        <div class="bg-slate-800 px-5 py-3 rounded-xl">
            <span class="text-gray-400 text-sm">Total Bookings</span>
            <h2 class="text-2xl font-bold text-white">
                {{ $bookings->total() }}
            </h2>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl p-5 mb-6">

        <form method="GET" action="{{ route('admin.bookings.index') }}" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">

            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search reference, customer..." class="bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white">

            <select name="status" class="bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white">

            <option value="">All Booking Status</option>

                @foreach($statuses as $status)
                    <option value="{{ $status }}"
                        @selected(request('status') == $status)>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach

            </select>

            <select name="payment_status"
                    class="bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white">

                <option value="">All Payment Status</option>

                @foreach($paymentStatuses as $paymentStatus)
                    <option value="{{ $paymentStatus }}"
                        @selected(request('payment_status') == $paymentStatus)>
                        {{ ucfirst($paymentStatus) }}
                    </option>
                @endforeach

            </select>

            <select name="event_id" class="bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white">

                <option value="">All Events</option>

                @foreach($events as $event)
                    <option value="{{ $event->id }}"
                        @selected(request('event_id') == $event->id)>
                        {{ $event->title }}
                    </option>
                @endforeach

            </select>

            <input type="date" name="from" value="{{ request('from') }}" class="bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white">

            <input type="date" name="to" value="{{ request('to') }}" class="bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white">

            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg px-5 py-3 font-semibold">
                Apply Filters
            </button>

            <a href="{{ route('admin.bookings.index') }}" class="bg-slate-700 hover:bg-slate-600 text-white rounded-lg px-5 py-3 text-center">
                Reset
            </a>

        </form>

        @if($errors->any())
            <div class="text-red-400 mt-3">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

    </div>

    {{-- Bookings Table --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl overflow-x-auto">

        <table class="w-full text-left text-sm">

            <thead class="bg-slate-800 text-gray-300">
                <tr>
                    <th class="p-4">#</th>
                    <th class="p-4">Reference</th>
                    <th class="p-4">Customer</th>
                    <th class="p-4">Event</th>
                    <th class="p-4">Quantity</th>
                    <th class="p-4">Amount</th>
                    <th class="p-4">Booking Status</th>
                    <th class="p-4">Payment</th>
                    <th class="p-4">Date</th>
                    <th class="p-4">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-700 text-gray-300">

                @forelse($bookings as $booking)

                    <tr class="hover:bg-slate-800">

                        <td class="p-4">
                            {{ $bookings->firstItem() + $loop->index }}
                        </td>

                        <td class="p-4 font-semibold text-indigo-400">
                            {{ $booking->booking_reference }}
                        </td>

                        <td class="p-4">
                            {{ $booking->user?->name ?? 'N/A' }}
                            <div class="text-xs text-gray-500">
                                {{ $booking->user?->email }}
                            </div>
                        </td>

                        <td class="p-4">
                            {{ $booking->event?->title ?? 'N/A' }}
                        </td>

                        <td class="p-4">
                            {{ $booking->quantity }}
                        </td>

                        <td class="p-4">
                            ₹{{ number_format((float)$booking->total_amount, 2) }}
                        </td>

                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-xs bg-blue-500/20 text-blue-400">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>

                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-xs
                                {{ $booking->payment_status == 'paid'
                                    ? 'bg-green-500/20 text-green-400'
                                    : 'bg-yellow-500/20 text-yellow-400' }}">
                                {{ ucfirst($booking->payment_status) }}
                            </span>
                        </td>

                        <td class="p-4 whitespace-nowrap">
                            {{ $booking->created_at?->format('d M Y') }}
                        </td>

                        <td class="p-4">
                            <a href="{{ route('admin.bookings.show', $booking->id) }}"
                               class="text-indigo-400 hover:text-indigo-300 font-semibold">
                                View Details
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="10"
                            class="text-center p-10 text-gray-400">
                            No bookings found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="p-5">
            {{ $bookings->links() }}
        </div>

    </div>

</div>

@endsection
