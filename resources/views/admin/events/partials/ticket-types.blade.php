
@php
    $ticketRows = old('ticket_types');

    if (!$ticketRows) {
        $ticketRows = isset($event)
            ? $event->ticketTypes->map(fn($ticket) => [
                'id' => $ticket->id,
                'name' => $ticket->name,
                'price' => number_format($ticket->price_paise / 100, 2, '.', ''),
                'quantity' => $ticket->total_quantity,
                'max_per_order' => $ticket->max_per_order,
            ])->toArray()
            : [];
    }

    if (empty($ticketRows)) {
        $ticketRows = [[
            'name' => 'General',
            'price' => isset($event) ? $event->price : '499',
            'quantity' => isset($event) ? $event->available_tickets : 100,
            'max_per_order' => 10,
        ]];
    }
@endphp


<div class="mt-8">
    <h2 class="text-xl font-bold text-white mb-2">
        Ticket Types & Inventory
    </h2>

    <p class="text-gray-400 text-sm mb-5">
        Add General, VIP or other ticket categories.
        Prices are entered in rupees and saved in paise.
    </p>

    <div id="ticket-container" class="space-y-4">

        @foreach($ticketRows as $index => $ticket)
            <div class="ticket-row bg-slate-800 border border-slate-700 rounded-xl p-5">

                @if(data_get($ticket, 'id'))
                    <input type="hidden" name="ticket_types[{{ $index }}][id]" value="{{ data_get($ticket, 'id') }}">
                @endif

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    <div>
                        <label class="text-gray-300 text-sm">Ticket Name</label>
                        <input type="text" name="ticket_types[{{ $index }}][name]" value="{{ data_get($ticket, 'name') }}" required class="w-full mt-2 bg-slate-900 border border-slate-600 rounded-lg p-3 text-white">
                    </div>

                    <div>
                        <label class="text-gray-300 text-sm">Price (₹)</label>
                        <input type="number" name="ticket_types[{{ $index }}][price]" value="{{ data_get($ticket, 'price') }}" min="0" step="0.01" required class="w-full mt-2 bg-slate-900 border border-slate-600 rounded-lg p-3 text-white">
                    </div>

                    <div>
                        <label class="text-gray-300 text-sm">Total Quantity</label>
                        <input type="number" name="ticket_types[{{ $index }}][quantity]" value="{{ data_get($ticket, 'quantity') }}" min="1" required class="w-full mt-2 bg-slate-900 border border-slate-600 rounded-lg p-3 text-white">
                    </div>

                    <div>
                        <label class="text-gray-300 text-sm">Max Per Order</label>
                        <input type="number" name="ticket_types[{{ $index }}][max_per_order]"
                               value="{{ data_get($ticket, 'max_per_order') }}" min="1" required
                               class="w-full mt-2 bg-slate-900 border border-slate-600 rounded-lg p-3 text-white">
                    </div>

                </div>

                <button type="button"
                        onclick="removeTicketRow(this)"
                        class="mt-4 text-red-400 hover:text-red-300 text-sm">
                    Remove Ticket Type
                </button>

            </div>
        @endforeach

    </div>

    <button type="button"
            onclick="addTicketRow()"
            class="mt-4 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-lg">
        + Add Ticket Type
    </button>

    @error('ticket_types')
        <p class="text-red-400 mt-3">{{ $message }}</p>
    @enderror

</div>

<script>
let ticketIndex = {{ count($ticketRows) }};

function addTicketRow() {
    const container = document.getElementById('ticket-container');

    const html = `
        <div class="ticket-row bg-slate-800 border border-slate-700 rounded-xl p-5">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <div>
                    <label class="text-gray-300 text-sm">Ticket Name</label>
                    <input type="text" name="ticket_types[${ticketIndex}][name]"
                        required class="w-full mt-2 bg-slate-900 border border-slate-600 rounded-lg p-3 text-white">
                </div>

                <div>
                    <label class="text-gray-300 text-sm">Price (₹)</label>
                    <input type="number" name="ticket_types[${ticketIndex}][price]"
                        min="0" step="0.01" required
                        class="w-full mt-2 bg-slate-900 border border-slate-600 rounded-lg p-3 text-white">
                </div>

                <div>
                    <label class="text-gray-300 text-sm">Total Quantity</label>
                    <input type="number" name="ticket_types[${ticketIndex}][quantity]"
                        min="1" required
                        class="w-full mt-2 bg-slate-900 border border-slate-600 rounded-lg p-3 text-white">
                </div>

                <div>
                    <label class="text-gray-300 text-sm">Max Per Order</label>
                    <input type="number" name="ticket_types[${ticketIndex}][max_per_order]"
                        min="1" required
                        class="w-full mt-2 bg-slate-900 border border-slate-600 rounded-lg p-3 text-white">
                </div>

            </div>

            <button type="button" onclick="removeTicketRow(this)"
                class="mt-4 text-red-400 text-sm">
                Remove Ticket Type
            </button>
        </div>
    `;

    container.insertAdjacentHTML('beforeend', html);
    ticketIndex++;
}

function removeTicketRow(button) {
    const rows = document.querySelectorAll('.ticket-row');

    if (rows.length <= 1) {
        alert('At least one ticket type is required.');
        return;
    }

    button.closest('.ticket-row').remove();
}
</script>
