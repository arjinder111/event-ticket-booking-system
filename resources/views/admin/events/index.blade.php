@extends('admin.layouts.app')

@section('title', 'Manage Events')

@section('content')

<div class="p-6">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-white">Manage Events</h1>
            <p class="text-slate-400 mt-2">Create, update and manage all events.</p>
        </div>

        <a href="{{ route('admin.events.create') }}"
           class="bg-violet-600 hover:bg-violet-700 text-white px-6 py-3 rounded-xl font-semibold">
            + Add New Event
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/30 text-green-400 p-4 rounded-xl mb-5">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-xl mb-5">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-slate-900 border border-white/10 rounded-2xl p-5 mb-6">

        <form method="GET" action="{{ route('admin.events.index') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search event or city..."
                   class="bg-slate-800 border border-white/10 rounded-xl px-4 py-3 text-white">

            <select name="category"
                    class="bg-slate-800 border border-white/10 rounded-xl px-4 py-3 text-white">

                <option value="">All Categories</option>

                @foreach($categories as $category)
                    <option value="{{ $category }}"
                        @selected(request('category') == $category)>
                        {{ $category }}
                    </option>
                @endforeach

            </select>

            <div class="flex gap-2">
                <button type="submit"
                        class="bg-violet-600 hover:bg-violet-700 px-6 py-3 rounded-xl text-white">
                    Search
                </button>

                <a href="{{ route('admin.events.index') }}"
                   class="bg-slate-700 hover:bg-slate-600 px-6 py-3 rounded-xl text-white">
                    Reset
                </a>
            </div>

        </form>

    </div>

    <div class="bg-slate-900 border border-white/10 rounded-2xl overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm text-slate-300">

                <thead class="bg-slate-800 text-slate-200 uppercase text-xs">
                    <tr>
                        <th class="p-4">Image</th>
                        <th class="p-4">Event</th>
                        <th class="p-4">Category</th>
                        <th class="p-4">Date</th>
                        <th class="p-4">Price</th>
                        <th class="p-4">Tickets</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-white/10">

                    @forelse($events as $event)

                        <tr class="hover:bg-slate-800/50">

                            <td class="p-4">
                                @if($event->image)
                                    <img src="{{ asset('storage/'.$event->image) }}"
                                         class="w-16 h-12 object-cover rounded-lg"
                                         alt="{{ $event->title }}">
                                @else
                                    <div class="w-16 h-12 bg-slate-700 rounded-lg flex items-center justify-center">
                                        🎟️
                                    </div>
                                @endif
                            </td>

                            <td class="p-4">
                                <p class="font-semibold text-white">
                                    {{ $event->title }}
                                </p>
                                <p class="text-xs text-slate-400">
                                    {{ $event->city }}
                                </p>
                            </td>

                            <td class="p-4">{{ $event->category }}</td>

                            <td class="p-4">
                                {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y, h:i A') }}
                            </td>

                            <td class="p-4">
                                ₹{{ number_format((float)$event->price, 2) }}
                            </td>

                            <td class="p-4">
                                <span class="text-green-400">
                                    {{ $event->available_tickets }}
                                </span>
                                /
                                {{ $event->total_tickets }}
                            </td>

                            <td class="p-4">
                                @if($event->status === 'published')
                                    <span class="bg-green-500/10 text-green-400 px-3 py-1 rounded-full text-xs">
                                        Published
                                    </span>
                                @else
                                    <span class="bg-yellow-500/10 text-yellow-400 px-3 py-1 rounded-full text-xs">
                                        Draft
                                    </span>
                                @endif
                            </td>

                            <td class="p-4">
                                <div class="flex gap-2">

                                    <a href="{{ route('admin.events.edit', $event) }}"
                                       class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.events.destroy', $event) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this event?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg">
                                            Delete
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-12 text-slate-400">
                                No events found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="p-5">
            {{ $events->links() }}
        </div>

    </div>

</div>

@endsection