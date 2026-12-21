<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::where('status', 'published')
            ->where('event_date', '>=', now())
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('city', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category', $request->category);
            })
            ->latest('event_date')
            ->paginate(9)
            ->withQueryString();

        $categories = Event::where('status', 'published')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('events.index', compact('events', 'categories'));
    }

    public function show(Event $event)
    {
        abort_unless(
            $event->status === 'published' && $event->event_date >= now(),
            404
        );

        $relatedEvents = Event::where('status', 'published')
            ->where('category', $event->category)
            ->where('id', '!=', $event->id)
            ->where('event_date', '>=', now())
            ->take(3)
            ->get();
            
        $event->load('ticketTypes');

        return view('events.show', compact('event', 'relatedEvents'));
    }
}