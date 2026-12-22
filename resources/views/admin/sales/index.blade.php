
@extends('admin.layouts.app')

@section('title', 'Sales Summary - Eventify')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-10">

    <div class="flex flex-col md:flex-row justify-between gap-4 mb-10">

        <div>
            <h1 class="text-3xl font-bold">Sales Summary</h1>

            <p class="text-slate-400 mt-2">
                Track event ticket sales, revenue and refunds.
            </p>
        </div>

    </div>

    {{-- Overall Summary Cards --}}

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">

        <div class="bg-slate-900 border border-white/10 rounded-2xl p-6">

            <p class="text-slate-400 text-sm">Tickets Sold</p>

            <h2 class="text-3xl font-bold mt-3">
                {{ number_format($totals['tickets_sold']) }}
            </h2>

        </div>

        <div class="bg-slate-900 border border-white/10 rounded-2xl p-6">

            <p class="text-slate-400 text-sm">Gross Revenue</p>

            <h2 class="text-3xl font-bold text-green-400 mt-3">
                ₹{{ number_format($totals['gross_revenue_paise'] / 100, 2) }}
            </h2>

        </div>

        <div class="bg-slate-900 border border-white/10 rounded-2xl p-6">

            <p class="text-slate-400 text-sm">Refunded Amount</p>

            <h2 class="text-3xl font-bold text-red-400 mt-3">
                ₹{{ number_format($totals['refunded_amount_paise'] / 100, 2) }}
            </h2>

        </div>

        <div class="bg-slate-900 border border-white/10 rounded-2xl p-6">

            <p class="text-slate-400 text-sm">Net Revenue</p>

            <h2 class="text-3xl font-bold text-violet-400 mt-3">
                ₹{{ number_format($totals['net_revenue_paise'] / 100, 2) }}
            </h2>

        </div>

    </div>

    {{-- Event Wise Sales --}}

    <div class="bg-slate-900 border border-white/10 rounded-2xl overflow-hidden">

        <div class="p-6 border-b border-white/10">

            <h2 class="text-xl font-bold">
                Event Wise Sales Report
            </h2>

            <p class="text-slate-400 text-sm mt-2">
                Revenue and refund details for each event.
            </p>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left whitespace-nowrap">

                <thead class="bg-slate-800 text-slate-300">

                    <tr>
                        <th class="p-5">Event</th>
                        <th class="p-5">Tickets Sold</th>
                        <th class="p-5">Gross Revenue</th>
                        <th class="p-5">Refunded</th>
                        <th class="p-5">Net Revenue</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-white/10">

                    @forelse($events as $event)

                        @php

                            $gross = (int) ($event->gross_revenue_paise ?? 0);

                            $refunded = (int) ($event->refunded_amount_paise ?? 0);

                            $net = $gross - $refunded;

                        @endphp

                        <tr class="hover:bg-white/5 transition">

                            <td class="p-5">

                                <p class="font-semibold">
                                    {{ $event->title }}
                                </p>

                                <p class="text-xs text-slate-400 mt-1">
                                    {{ $event->event_date->format('d M Y') }}
                                </p>

                            </td>

                            <td class="p-5 font-semibold">
                                {{ number_format((int) $event->tickets_sold) }}
                            </td>

                            <td class="p-5 text-green-400">
                                ₹{{ number_format($gross / 100, 2) }}
                            </td>

                            <td class="p-5 text-red-400">
                                ₹{{ number_format($refunded / 100, 2) }}
                            </td>

                            <td class="p-5 text-violet-400 font-bold">
                                ₹{{ number_format($net / 100, 2) }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="p-10 text-center text-slate-400">

                                No event sales found.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="p-5 border-t border-white/10">
            {{ $events->links() }}
        </div>

    </div>

</div>

@endsection
