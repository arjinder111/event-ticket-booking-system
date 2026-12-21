<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;    
use App\Models\User;
use App\Models\Event;
use App\Models\Booking;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();

        $totalEvents = Event::count();

        $totalBookings = Booking::count();

        $totalRevenue = Booking::where('payment_status', 'paid')
            ->sum('total_amount');

        $recentBookings = Booking::with(['user', 'event'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalUsers','totalEvents','totalBookings','totalRevenue','recentBookings'));
    }
}
