<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\TicketType;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
    {
        $categories = Event::whereNotNull('category')->where('category', '!=', '')->distinct()->orderBy('category')->pluck('category');

            $events = Event::query()->where('status', 'published')->when($request->search, function ($query, $search) {$query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
                });
            })
            ->when($request->category, function ($query, $category) {
                $query->where('category', $category);
            })
            ->latest()->paginate(9)->withQueryString();

        return view('admin.events.index', compact('events', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
   
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',

            'description' => 'required|string',
            'venue' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'event_date' => 'required|date',
            'status' => 'required|in:draft,published,cancelled',
            'image' => 'nullable|image|max:2048',

            'ticket_types' => 'required|array|min:1',
            'ticket_types.*.name' => 'required|string|max:100',
            'ticket_types.*.price' => 'required|numeric|min:0',
            'ticket_types.*.quantity' => 'required|integer|min:1',
            'ticket_types.*.max_per_order' => 'required|integer|min:1',
        ]);

        $image = null;

        if ($request->hasFile('image')) {

            $image = $request->file('image')->store('events', 'public');
        }

        DB::transaction(function () use ($validated, $image) {

            $types = $validated['ticket_types'];

            $totalTickets = collect($types)->sum('quantity');

            $event = Event::create([
                'title' => $validated['title'],
                'slug' => Str::slug($validated['title']) . '-' . Str::lower(Str::random(5)),

                  'category' => $validated['category'],
                 'description' => $validated['description'],
                'venue' => $validated['venue'],
                'city' => $validated['city'],

                'event_date' => $validated['event_date'],
                'status' => $validated['status'],
                'image' => $image,
                 'price' => collect($types)->min('price'),
                'total_tickets' => $totalTickets,
                'available_tickets' => $totalTickets,
            ]);

            foreach ($types as $type) {

                $event->ticketTypes()->create([

                    'name' => $type['name'],
                    'price_paise' => (int) round($type['price'] * 100),
                     'total_quantity' => $type['quantity'],

                    'available_quantity' => $type['quantity'],
                    'max_per_order' => $type['max_per_order'],
                ]);
            }
        });

        return redirect()->route('admin.events.index')->with('success', 'Event and ticket types created successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
    
    public function update(Request $request, Event $event)
    {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'category' => 'required|string|max:255',
                'description' => 'required|string',
                'venue' => 'required|string|max:255',

                'city' => 'required|string|max:255',
                'event_date' => 'required|date',
            'status' => 'required|in:draft,published,cancelled',
            'image' => 'nullable|image|max:2048',
            'ticket_types' => 'required|array|min:1',
                'ticket_types.*.id' => 'nullable|integer',
                'ticket_types.*.name' => 'required|string|max:100',
                'ticket_types.*.price' => 'required|numeric|min:0',
                'ticket_types.*.quantity' => 'required|integer|min:1',
                'ticket_types.*.max_per_order' => 'required|integer|min:1',
        ]);

        $oldImage = $event->image;

        $newImage = $oldImage;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->store('events', 'public');
        }

        try {
            DB::transaction(function () use ($validated, $event, $newImage) {

                $event = Event::whereKey($event->id)->lockForUpdate()->firstOrFail();

                $types = $validated['ticket_types'];

                $submittedIds = collect($types)->pluck('id')->filter()->values();

                $existingIds = $event->ticketTypes()->whereIn('id', $submittedIds)->pluck('id');

                if ($existingIds->count() !== $submittedIds->count()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'ticket_types' => 'Invalid ticket type',
                    ]);
                }

              $keepIds = [];

                foreach ($types as $type) {

                    if (!empty($type['id'])) {

                        $ticket = $event->ticketTypes()->whereKey($type['id'])->lockForUpdate()->firstOrFail();

                        $usedQuantity = $ticket->total_quantity - $ticket->available_quantity;

                        if ($type['quantity'] < $usedQuantity) {
                            throw \Illuminate\Validation\ValidationException::withMessages([
                                'ticket_types' => "Quantity cannot be less than reserved or sold tickets for {$ticket->name}.",
                            ]);
                        }

                            $ticket->update([
                            'name' => $type['name'],

                              'price_paise' => (int) round($type['price'] * 100),
                             'total_quantity' => $type['quantity'],
                             'available_quantity' => $type['quantity'] - $usedQuantity,
                             'max_per_order' => $type['max_per_order'],
                        ]);

                    } else {

                        $ticket = $event->ticketTypes()->create([
                            'name' => $type['name'],
                               'price_paise' => (int) round($type['price'] * 100),
                            'total_quantity' => $type['quantity'],
                               'available_quantity' => $type['quantity'],
                            'max_per_order' => $type['max_per_order'],
                        ]);
                    }

                    $keepIds[] = $ticket->id;
                }

                $removedTypes = $event->ticketTypes()->whereNotIn('id', $keepIds)->get();

                    foreach ($removedTypes as $ticket) {

                    if ($ticket->bookings()->exists() || $ticket->tickets()->exists()) {
                          throw \Illuminate\Validation\ValidationException::withMessages([
                            'ticket_types' => "Cannot remove {$ticket->name} because bookings or tickets already exist",
                        ]);
                    }

                        $ticket->delete();
                }

                $event->update([
                    'title' => $validated['title'],
                    
                    'slug' => Str::slug($validated['title']) . '-' . $event->id,
                    'category' => $validated['category'],
                    
                    'description' => $validated['description'],
                    'venue' => $validated['venue'],
                     'city' => $validated['city'],
                    'event_date' => $validated['event_date'],
                    'status' => $validated['status'],
                     'image' => $newImage,
                    'price' => $event->ticketTypes()->min('price_paise') / 100,
                    'total_tickets' => $event->ticketTypes()->sum('total_quantity'),
                    'available_tickets' => $event->ticketTypes()->sum('available_quantity'),
                ]);
            });

        } catch (\Throwable $e) {

            if ($newImage !== $oldImage && $newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $e;
        }

        if ($oldImage && $newImage !== $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.events.index')->with('success', 'Event and ticket types updated successfully');
    }


    public function destroy(Event $event)
    {
         if ($event->bookings()->exists()) {
            return back()->with('error',
                'This event have bookings or cannot be deleted.'
            );
        }

        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Event deleted successfully!');
    }

}
