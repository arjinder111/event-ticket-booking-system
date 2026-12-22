
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('events')
            ->orderBy('id')
            ->chunkById(100, function ($events) {

                foreach ($events as $event) {

                    if (DB::table('ticket_types')
                        ->where('event_id', $event->id)
                        ->exists()) {
                        continue;
                    }

                    DB::table('ticket_types')->insert([
                        'event_id' => $event->id,
                        'name' => 'General',
                        'price_paise' => (int) round($event->price * 100),
                        'total_quantity' => $event->total_tickets,
                        'available_quantity' => $event->available_tickets,
                        'max_per_order' => 10,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });
    }

    public function down(): void
    {
        // Do not delete migrated ticket types or existing booking data.
    }
};
