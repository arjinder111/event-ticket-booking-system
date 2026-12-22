<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Event;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BookingOversellingTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_book_more_tickets_than_available(): void
    {
        $user = User::factory()->create();

        $event = Event::factory()->create([
            'available_tickets' => 1,
        ]);

        $response = $this->actingAs($user)->post(
            route('bookings.store'),
            [
                'event_id' => $event->id,
                'quantity' => 2,
            ]
        );

        $this->assertDatabaseCount('bookings', 0);

        $this->assertEquals(
            1,
            $event->fresh()->available_tickets
        );
    }
}