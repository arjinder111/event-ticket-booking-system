
@extends('layouts.app')

@section('title', 'Eventify - Discover Amazing Events')

@section('content')

<!-- NAVBAR -->
<nav class="border-b border-white/10 bg-slate-950/95">
    <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

        <a href="/" class="text-3xl font-extrabold text-violet-400">
            Eventify<span class="text-white">.</span>
        </a>

        <div class="hidden md:flex gap-8 text-slate-300">
            <a href="/" class="hover:text-violet-400">Home</a>
            <a href="/events" class="hover:text-violet-400">Events</a>
            <a href="#categories" class="hover:text-violet-400">Categories</a>
            <a href="#about" class="hover:text-violet-400">About</a>
        </div>

        <div class="flex gap-3 items-center">
            @auth
                <a href="{{ url('user/dashboard') }}"
                   class="px-5 py-2 rounded-lg bg-violet-600 hover:bg-violet-700">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="text-slate-300 hover:text-white">Login</a>

                <a href="{{ route('register') }}"
                   class="px-5 py-2 rounded-lg bg-violet-600 hover:bg-violet-700">
                    Register
                </a>
            @endauth
        </div>

    </div>
</nav>

<!-- HERO SECTION -->
<section class="relative overflow-hidden bg-gradient-to-br from-slate-950 via-violet-950 to-slate-950">

    <div class="max-w-7xl mx-auto px-6 py-28 text-center">

        <span class="inline-block px-5 py-2 mb-7 rounded-full bg-violet-500/20 text-violet-300 text-sm">
            ✨ Discover Experiences That Matter
        </span>

        <h1 class="text-5xl md:text-7xl font-extrabold leading-tight">
            Find Your Next
            <span class="text-violet-400">Amazing Event</span>
        </h1>

        <p class="mt-7 text-lg text-slate-300 max-w-2xl mx-auto">
            Discover concerts, conferences, festivals and unforgettable
            experiences. Book your tickets in just a few clicks.
        </p>

        <div class="mt-10 max-w-3xl mx-auto flex flex-col md:flex-row gap-3 bg-white/10 border border-white/10 p-3 rounded-2xl">

            <input type="text"
                   placeholder="Search events..."
                   class="flex-1 bg-transparent px-5 py-3 outline-none text-white placeholder-slate-400">

            <a href="#events"
               class="bg-violet-600 hover:bg-violet-700 px-8 py-3 rounded-xl font-semibold">
                Explore Events
            </a>

        </div>

        <div class="mt-12 flex justify-center gap-12 text-slate-300">
            <div>
                <h3 class="text-3xl font-bold text-white">500+</h3>
                <p>Events</p>
            </div>
            <div>
                <h3 class="text-3xl font-bold text-white">10K+</h3>
                <p>Customers</p>
            </div>
            <div>
                <h3 class="text-3xl font-bold text-white">50+</h3>
                <p>Cities</p>
            </div>
        </div>

    </div>
</section>

<!-- CATEGORIES -->
<section id="categories" class="max-w-7xl mx-auto px-6 py-20">

    <div class="mb-10">
        <p class="text-violet-400 font-semibold">EXPLORE BY CATEGORY</p>
        <h2 class="text-3xl md:text-4xl font-bold mt-2">Popular Categories</h2>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-5">

        @foreach([
            ['🎵', 'Music & Concerts'],
            ['💻', 'Technology'],
            ['💼', 'Business'],
            ['🎨', 'Arts & Culture']
        ] as $category)

            <div class="bg-slate-900 border border-white/10 rounded-2xl p-8 text-center hover:border-violet-500 transition">
                <div class="text-4xl mb-4">{{ $category[0] }}</div>
                <h3 class="font-semibold">{{ $category[1] }}</h3>
            </div>

        @endforeach

    </div>
</section>

<!-- EVENTS -->
<section id="events" class="bg-slate-900/60 py-20">

    <div class="max-w-7xl mx-auto px-6">

        <div class="flex justify-between items-end mb-10">
            <div>
                <p class="text-violet-400 font-semibold">DON'T MISS OUT</p>
                <h2 class="text-3xl md:text-4xl font-bold mt-2">
                    Featured Events
                </h2>
            </div>

            <a href="#events" class="text-violet-400 hover:text-violet-300">
                View All →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            @foreach($events as $event)

                <div class="bg-slate-900 border border-white/10 rounded-2xl overflow-hidden hover:border-violet-500 transition">

                    <img src="{{ $event['image'] }}"
                         alt="{{ $event['title'] }}"
                         class="w-full h-56 object-cover">

                    <div class="p-6">

                        <span class="text-xs bg-violet-500/20 text-violet-300 px-3 py-1 rounded-full">
                            {{ $event['category'] }}
                        </span>

                        <h3 class="text-xl font-bold mt-4">
                            {{ $event['title'] }}
                        </h3>

                        <p class="text-slate-400 mt-3">
                            📅 {{ $event['date'] }}
                        </p>

                        <p class="text-slate-400 mt-2">
                            📍 {{ $event['location'] }}
                        </p>

                        <div class="flex justify-between items-center mt-6 pt-5 border-t border-white/10">

                            <div>
                                <p class="text-xs text-slate-400">Starting from</p>
                                <p class="text-2xl font-bold text-violet-400">
                                    ₹{{ number_format($event['price']) }}
                                </p>
                            </div>

                            <a href="{{ route('login') }}"
                               class="bg-violet-600 hover:bg-violet-700 px-5 py-3 rounded-lg text-sm font-semibold">
                                Book Now
                            </a>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>
    </div>
</section>

<!-- CTA -->
<section id="about" class="max-w-7xl mx-auto px-6 py-24 text-center">

    <h2 class="text-4xl font-extrabold">
        Ready to Experience Something Amazing?
    </h2>

    <p class="text-slate-400 mt-5">
        Join Eventify and never miss your favourite events.
    </p>

    <a href="{{ route('register') }}"
       class="inline-block mt-8 bg-violet-600 hover:bg-violet-700 px-8 py-4 rounded-xl font-semibold">
        Get Started Today
    </a>

</section>

<!-- FOOTER -->
<footer class="border-t border-white/10 py-8">

    <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between gap-4 text-slate-400">

        <p>© {{ date('Y') }} Eventify. All rights reserved.</p>

        <p>Discover. Book. Experience.</p>

    </div>

</footer>

@endsection
