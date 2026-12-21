
@extends('user.layouts.app')

@section('title', 'My Dashboard')
@section('page-heading', 'My Dashboard')

@section('content')

<div style="background:white;padding:25px;border-radius:12px;margin-bottom:25px;">
    <h2>Welcome, {{ auth()->user()->name }}! 👋</h2>
    <p>Manage your events and bookings from your personal dashboard.</p>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;">

    <a href="{{ route('events.index') }}"
       style="background:white;padding:25px;border-radius:12px;text-decoration:none;color:#172033;">
        <h3>🎫 Browse Events</h3>
        <p>Explore upcoming events.</p>
    </a>

    <a href="{{ route('bookings.index') }}"
       style="background:white;padding:25px;border-radius:12px;text-decoration:none;color:#172033;">
        <h3>📅 My Bookings</h3>
        <p>Manage your reservations.</p>
    </a>

    <a href="{{ route('profile.edit') }}"
       style="background:white;padding:25px;border-radius:12px;text-decoration:none;color:#172033;">
        <h3>👤 My Profile</h3>
        <p>Update your account details.</p>
    </a>

</div>

@endsection
