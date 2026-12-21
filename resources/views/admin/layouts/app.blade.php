
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Eventify</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f4f6fb; }
        .sidebar {
            width: 250px; height: 100vh; position: fixed;
            top: 0; left: 0; background: #172033;
            color: white; padding: 25px 15px; box-sizing: border-box;
        }
        .brand { font-size: 23px; font-weight: bold; margin: 5px 10px 35px; color: #60a5fa; }
        .sidebar a {
            display: block; padding: 13px 15px; margin: 7px 0;
            color: #cbd5e1; text-decoration: none; border-radius: 7px;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #2563eb; color: white;
        }
        .main-content { margin-left: 250px; padding: 30px; }
        .topbar {
            background: white; padding: 18px 25px; border-radius: 10px;
            margin-bottom: 25px; display: flex; justify-content: space-between;
        }
        @media(max-width: 768px) {
            .sidebar { width: 200px; }
            .main-content { margin-left: 200px; padding: 15px; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand">EVENTIFY ADMIN</div>

    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
       📊 Dashboard
    </a>

    <a href="{{ route('admin.events.index') }}"
       class="{{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
       🎫 Events Management
    </a>

    <a href="{{ route('admin.bookings.index') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-xl
        {{ request()->routeIs('admin.bookings.*')
            ? 'bg-indigo-600 text-white'
            : 'text-gray-400 hover:bg-slate-800 hover:text-white' }}">

            <span>📋</span>
            <span>Bookings</span>

        </a>

    <a href="{{ route('admin.refunds.index') }}"
    class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-slate-800 hover:text-white">

        <span>💸</span>

        <span>Refund Management</span>

    </a>
        <a href="{{ route('admin.sales.summary') }}"
    class="flex items-center gap-3">
        <span>📊</span>
        <span>Sales Summary</span>
    </a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" style="width:100%; padding:13px; margin-top:20px;
            background:#dc2626; color:white; border:0; border-radius:7px;
            cursor:pointer; text-align:left;">
            🚪 Logout
        </button>
    </form>
</div>

<div class="main-content">
    <div class="topbar">
        <strong>@yield('page-heading', 'Dashboard')</strong>
        <span>Admin Panel</span>
    </div>

    @yield('content')
</div>

</body>
</html>
