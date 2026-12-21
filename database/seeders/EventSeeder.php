<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = [
            [
                'title' => 'Live Music Festival 2027',
                'category' => 'Music',
                'description' => 'Experience an unforgettable night of live music, entertainment and performances.',
                'venue' => 'Sector 34 Exhibition Ground',
                'city' => 'Chandigarh',
                'event_date' => now()->addDays(30)->setTime(18, 0),
                'image' => 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=1000',
                'price' => 999,
                'total_tickets' => 1000,
                'available_tickets' => 1000,
            ],
            [
                'title' => 'Technology Innovation Summit',
                'category' => 'Technology',
                'description' => 'Connect with developers, entrepreneurs and technology leaders.',
                'venue' => 'IT City',
                'city' => 'Mohali',
                'event_date' => now()->addDays(45)->setTime(10, 0),
                'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1000',
                'price' => 1499,
                'total_tickets' => 500,
                'available_tickets' => 500,
            ],
                [
                'title' => 'Business Networking Night',
                'category' => 'Business',
                'description' => 'Meet business professionals and explore new opportunities.',
                'venue' => 'Business Centre',
                'city' => 'Delhi',
                'event_date' => now()->addDays(60)->setTime(17, 0),
                'image' => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=1000',
                'price' => 799,
                'total_tickets' => 300,
                'available_tickets' => 300,
            ],
            [
                'title' => 'Art and Culture Exhibition',
                'category' => 'Arts',
                'description' => 'Explore creative artwork, culture and artistic experiences.',
                'venue' => 'Art Gallery',
                'city' => 'Amritsar',
                'event_date' => now()->addDays(75)->setTime(11, 0),
                'image' => 'https://images.unsplash.com/photo-1531058020387-3be344556be6?w=1000',
                'price' => 499,
                'total_tickets' => 200,
                'available_tickets' => 200,
            ],
        ];

        foreach ($events as $data) {
            Event::firstOrCreate(
                ['slug' => Str::slug($data['title'])],
                array_merge($data, [
                    'slug' => Str::slug($data['title']),
                    'status' => 'published',
                ])
            );
        }
    }
}
