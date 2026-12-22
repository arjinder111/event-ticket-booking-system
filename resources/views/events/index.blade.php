
@extends('layouts.app')

@section('title', 'Explore Events - Eventify')

@section('content')

<nav class="border-b border-white/10">
    <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between">
        <a href="/" class="text-3xl font-bold text-violet-400">Eventify.</a>
        <div class="flex gap-6 items-center">
            <a href="/" class="text-slate-300">Home</a>
            <a href="{{ route('events.index') }}" class="text-violet-400">Events</a>
            @guest
                <a href="{{ route('login') }}">Login</a>
            @else
                <a href="{{ url('user/dashboard') }}">Dashboard</a>
            @endguest
        </div>
    </div>
</nav>

<section class="max-w-7xl mx-auto px-6 py-16">

    <p class="text-violet-400 font-semibold">DISCOVER EXPERIENCES</p>

    <h1 class="text-4xl md:text-5xl font-bold mt-3">
        Explore All Events
    </h1>

    <p class="text-slate-400 mt-4">
        Find and book your next unforgettable experience.
    </p>

    <form method="GET" action="{{ route('events.index') }}"
          class="mt-10 flex flex-col md:flex-row gap-4">

        <input type="text" name="search"
               value="{{ request('search') }}"
               placeholder="Search events or cities..."
               class="flex-1 bg-slate-900 border border-white/10 rounded-xl px-5 py-4 text-white">

        <select name="category"
                class="bg-slate-900 border border-white/10 rounded-xl px-5 py-4 text-white">
            <option value="">All Categories</option>
            @foreach($categories as $category)
                <option value="{{ $category }}"
                    @selected(request('category') == $category)>
                    {{ $category }}
                </option>
            @endforeach
        </select>

        <button type="submit"
                class="bg-violet-600 hover:bg-violet-700 px-8 py-4 rounded-xl font-semibold">
            Search
        </button>

    </form>

    <div class="flex justify-between items-center mt-12 mb-8">
        <h2 class="text-2xl font-bold">Upcoming Events</h2>
        <p class="text-slate-400">{{ $events->total() }} Events Found</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

        @forelse($events as $event)
        @php
            $imageUrl = $event->image
                ? (
                    \Illuminate\Support\Str::startsWith($event->image, ['http://', 'https://'])
                        ? $event->image
                        : asset('storage/' . $event->image)
                )
                : 'https://placehold.co/800x500/1e1b4b/ffffff?text=Eventify';
        @endphp

            <div class="bg-slate-900 border border-white/10 rounded-2xl overflow-hidden hover:border-violet-500 transition">

                <img src="{{ $imageUrl }}"
                    alt="{{ $event->title }}"
                    class="w-full h-56 object-cover">

                <div class="p-6">

                    <span class="bg-violet-500/20 text-violet-300 px-3 py-1 rounded-full text-xs">
                        {{ $event->category }}
                    </span>

                    <h3 class="text-xl font-bold mt-4">
                        {{ $event->title }}
                    </h3>

                    <p class="text-slate-400 mt-3">
                        📅 {{ $event->event_date->format('d M Y, h:i A') }}
                    </p>

                    <p class="text-slate-400 mt-2">
                        📍 {{ $event->venue }}, {{ $event->city }}
                    </p>

                    <div class="flex justify-between items-center mt-6 pt-5 border-t border-white/10">

                        <div>
                            <p class="text-xs text-slate-400">Starting from</p>
                            <p class="text-2xl font-bold text-violet-400">
                                ₹{{ number_format((float)$event->price, 2) }}
                            </p>
                        </div>

                        <a href="{{ route('events.show', $event) }}"
                           class="bg-violet-600 hover:bg-violet-700 px-5 py-3 rounded-lg">
                            View Details
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-span-full text-center py-20">
                <h3 class="text-2xl font-bold">No Events Found</h3>
                <p class="text-slate-400 mt-3">
                    Try another search or category.
                </p>
            </div>

        @endforelse

    </div>

    <div class="mt-12">
        {{ $events->links() }}
    </div>

</section>

@endsection
