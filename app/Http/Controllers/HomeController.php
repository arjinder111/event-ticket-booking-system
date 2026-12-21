<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $events = [
                [
                    'title' => 'Live Music Festival 2027',
                    'category' => 'Music',
                    'date' => '15 Jan 2027',
                    'location' => 'Chandigarh, India',
                    'price' => 999,
                    'image' => 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=800',
                    'featured' => true,
                ],
                [
                    'title' => 'Tech Innovation Summit',
                    'category' => 'Technology',
                    'date' => '22 Jan 2027',
                    'location' => 'Mohali, India',
                    'price' => 1499,
                    'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800',
                    'featured' => true,
                ],
            [
                'title' => 'Business Networking Night',
                'category' => 'Business',
                'date' => '05 Feb 2027',
                'location' => 'Delhi, India',
                'price' => 799,
                'image' => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=800',
                'featured' => false,
            ],
        ];

        return view('home', compact('events'));
    }
}
