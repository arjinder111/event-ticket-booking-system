
@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard Overview')

@section('content')

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:20px;">

    <div style="background:white;padding:25px;border-radius:12px;">
        <h3>Total Events</h3>
        <h1 style="color:#2563eb;">{{$totalEvents}}</h1>
        <p>All Events</p>
    </div>

    <div style="background:white;padding:25px;border-radius:12px;">
        <h3>Total Bookings</h3>
        <h1 style="color:#16a34a;">{{$totalBookings}}</h1>
        <p>All Bookings</p>
    </div>

    <div style="background:white;padding:25px;border-radius:12px;">
        <h3>Total Users</h3>
        <h1 style="color:#9333ea;">{{$totalUsers}}</h1>
        <p>Registered Users</p>
    </div>

    <div style="background:white;padding:25px;border-radius:12px;">
        <h3>Total Revenue</h3>
        <h1 style="color:#ea580c;">₹{{$totalRevenue}}</h1>
        <p>Total Payments</p>
    </div>

</div>

<div style="background:white;padding:25px;border-radius:12px;margin-top:25px;">
    <h2>Welcome to Eventify Admin Panel</h2>
    <p>Manage your events, bookings, users and payments from one place.</p>
</div>

@endsection
