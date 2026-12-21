<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div>
        <label class="block text-white mb-2">Event Title</label>
        <input type="text" name="title" value="{{ old('title', isset($event) ? $event->title : '') }}"
               class="w-full bg-slate-800 border border-white/10 rounded-xl px-4 py-3 text-white"
               placeholder="Enter event title">

        @error('title')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-white mb-2">Category</label>
        <input type="text" name="category" value="{{ old('category', isset($event) ? $event->category : '') }}"
               class="w-full bg-slate-800 border border-white/10 rounded-xl px-4 py-3 text-white"
               placeholder="Music, Sports, Technology...">

        @error('category')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-white mb-2">Venue</label>
        <input type="text" name="venue" value="{{ old('venue', isset($event) ? $event->venue : '') }}"
               class="w-full bg-slate-800 border border-white/10 rounded-xl px-4 py-3 text-white"
               placeholder="Enter venue">

        @error('venue')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-white mb-2">City</label>
        <input type="text" name="city" value="{{ old('city', isset($event) ? $event->city : '') }}"
               class="w-full bg-slate-800 border border-white/10 rounded-xl px-4 py-3 text-white"
               placeholder="Enter city">

        @error('city')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-white mb-2">Event Date & Time</label>
        <input type="datetime-local" name="event_date" value="{{ old('event_date', isset($event) ? \Carbon\Carbon::parse($event->event_date)->format('Y-m-d\TH:i') : '') }}"
               class="w-full bg-slate-800 border border-white/10 rounded-xl px-4 py-3 text-white">

        @error('event_date')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-white mb-2">Ticket Price (₹)</label>
        <input type="number" name="price" step="0.01" min="0"
               value="{{ old('price', isset($event) ? $event->price : '') }}"
               class="w-full bg-slate-800 border border-white/10 rounded-xl px-4 py-3 text-white"
               placeholder="Enter price">

        @error('price')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-white mb-2">Total Tickets</label>
        <input type="number" name="total_tickets" min="1"
               value="{{ old('total_tickets', isset($event) ? $event->total_tickets : '') }}"
               class="w-full bg-slate-800 border border-white/10 rounded-xl px-4 py-3 text-white"
               placeholder="Enter total tickets">

        @error('total_tickets')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-white mb-2">Event Status</label>
        <select name="status"
                class="w-full bg-slate-800 border border-white/10 rounded-xl px-4 py-3 text-white">

            <option value="published"
                @selected(old('status', isset($event) ? $event->status : 'published') == 'published')>
                Published
            </option>

            <option value="draft"
                @selected(old('status', isset($event) ? $event->status : '') == 'draft')>
                Draft
            </option>

        </select>

        @error('status')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-white mb-2">Event Description</label>
        <textarea name="description"
                  rows="5"
                  class="w-full bg-slate-800 border border-white/10 rounded-xl px-4 py-3 text-white"
                  placeholder="Enter event description">{{ old('description', isset($event) ? $event->description : '') }}</textarea>

        @error('description')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-white mb-2">Event Image</label>

        <input type="file" name="image" accept="image/*"
               class="w-full bg-slate-800 border border-white/10 rounded-xl px-4 py-3 text-white">

        <p class="text-slate-400 text-xs mt-2">
            Maximum image size: 2MB.
        </p>

        @error('image')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror

        @if(isset($event) && $event->image)
            <div class="mt-4">
                <p class="text-slate-300 text-sm mb-2">Current Image</p>
                <img src="{{ asset('storage/'.$event->image) }}"
                     class="w-40 h-28 object-cover rounded-xl"
                     alt="{{ $event->title }}">
            </div>
        @endif

    </div>

</div>