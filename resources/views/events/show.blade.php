
@extends('layouts.app')

@section('title', $event->title . ' - Eventify')

@section('content')

<nav class="border-b border-white/10">
    <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between">
        <a href="/" class="text-3xl font-bold text-violet-400">Eventify.</a>
        <a href="{{ route('events.index') }}" class="text-violet-400">
            ← All Events
        </a>
    </div>
</nav>

<section class="max-w-7xl mx-auto px-6 py-12">
 @php
            $imageUrl = $event->image
                ? (
                    \Illuminate\Support\Str::startsWith($event->image, ['http://', 'https://'])
                        ? $event->image
                        : asset('storage/' . $event->image)
                )
                : 'https://placehold.co/800x500/1e1b4b/ffffff?text=Eventify';
        @endphp
    <img src="{{ $imageUrl }}"
         alt="{{ $event->title }}"
         class="w-full h-72 md:h-[450px] object-cover rounded-3xl">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 mt-12">

        <div class="lg:col-span-2">

            <span class="bg-violet-500/20 text-violet-300 px-4 py-2 rounded-full text-sm">
                {{ $event->category }}
            </span>

            <h1 class="text-4xl md:text-5xl font-extrabold mt-6">
                {{ $event->title }}
            </h1>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-10">

                <div class="bg-slate-900 border border-white/10 rounded-xl p-6">
                    <p class="text-slate-400">Event Date</p>
                    <h3 class="text-xl font-bold mt-2">
                        {{ $event->event_date->format('d M Y') }}
                    </h3>
                    <p class="text-slate-400 mt-1">
                        {{ $event->event_date->format('h:i A') }}
                    </p>
                </div>

                <div class="bg-slate-900 border border-white/10 rounded-xl p-6">
                    <p class="text-slate-400">Location</p>
                    <h3 class="text-xl font-bold mt-2">
                        {{ $event->city }}
                    </h3>
                    <p class="text-slate-400 mt-1">{{ $event->venue }}</p>
                </div>

            </div>

            <h2 class="text-2xl font-bold mt-12">About This Event</h2>

            <p class="text-slate-300 leading-8 mt-5 whitespace-pre-line">
                {{ $event->description }}
            </p>

        </div>

        
        <aside>
            <div class="bg-slate-900 border border-white/10 rounded-2xl p-7 sticky top-8">

                @php
                    $availableTicketTypes = $event->ticketTypes->where('available_quantity', '>', 0);
                    $startingPrice = $event->ticketTypes->min('price_paise');
                @endphp

                <p class="text-slate-400">Starting Ticket Price</p>

                <h2 class="text-4xl font-extrabold text-violet-400 mt-2">
                    @if($startingPrice !== null)
                        ₹{{ number_format($startingPrice / 100, 2) }}
                    @else
                        Sold Out
                    @endif
                </h2>

                <div class="border-t border-white/10 my-6"></div>

                <h3 class="text-lg font-bold mb-4">Available Ticket Types</h3>

                @forelse($event->ticketTypes as $ticket)

                    <div class="border border-white/10 rounded-xl p-4 mb-4">

                        <div class="flex justify-between items-center">

                            <div>
                                <h4 class="font-bold text-white">
                                    {{ $ticket->name }}
                                </h4>

                                <p class="text-violet-400 font-bold mt-1">
                                    ₹{{ number_format($ticket->price_paise / 100, 2) }}
                                </p>
                            </div>

                            @if($ticket->available_quantity > 0)
                                <span class="text-green-400 text-sm">
                                    {{ $ticket->available_quantity }} Available
                                </span>
                            @else
                                <span class="text-red-400 text-sm font-bold">
                                    Sold Out
                                </span>
                            @endif

                        </div>

                    </div>

                @empty

                    <p class="text-red-400">
                        No ticket types available.
                    </p>

                @endforelse

                <div class="border-t border-white/10 my-6"></div>

                @if($availableTicketTypes->isNotEmpty())

                    @auth
                        <a href="{{ route('bookings.create', $event) }}"
                        class="block text-center bg-violet-600 hover:bg-violet-700 py-4 rounded-xl font-bold">
                            Book Tickets
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                        class="block text-center bg-violet-600 hover:bg-violet-700 py-4 rounded-xl font-bold">
                            Login to Book Tickets
                        </a>
                    @endauth

                @else

                    <button disabled
                            class="w-full bg-slate-700 text-slate-400 py-4 rounded-xl">
                        Sold Out
                    </button>

                @endif

            </div>
        </aside>


    </div>

    @if($relatedEvents->isNotEmpty())
        <h2 class="text-3xl font-bold mt-20 mb-8">Related Events</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedEvents as $related)
                <a href="{{ route('events.show', $related) }}"
                   class="bg-slate-900 border border-white/10 rounded-xl overflow-hidden">

                    <img src="{{ $related->image ?: 'https://placehold.co/800x500/1e1b4b/ffffff?text=Eventify' }}"
                         class="w-full h-40 object-cover"
                         alt="{{ $related->title }}">

                    <div class="p-5">
                        <h3 class="font-bold">{{ $related->title }}</h3>
                        <p class="text-violet-400 mt-2">
                            ₹{{ number_format((float)$related->price, 2) }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    @endif

</section>

@endsection
