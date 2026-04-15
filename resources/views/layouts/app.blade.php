<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Sekolah - UKK</title>
    <style>
        /* CSS SEDERHANA & MODERN (OFFLINE FRIENDLY) */
        :root { --primary: #2563eb; --dark: #1e293b; --light: #f8fafc; --danger: #ef4444; --success: #22c55e; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; display: flex; background: var(--light); }

        /* Sidebar */
        .sidebar { width: 250px; height: 100vh; background: var(--dark); color: white; position: fixed; }
        .sidebar h2 { padding: 20px; font-size: 1.2rem; border-bottom: 1px solid #334155; }
        .sidebar a { display: block; color: #cbd5e1; padding: 15px 20px; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover { background: #334155; color: white; }
        .sidebar a.active { background: var(--primary); color: white; }

        /* Main Content */
        .main { margin-left: 250px; width: 100%; padding: 20px; }
        .navbar { background: white; padding: 15px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 20px; }

        /* Tables & Cards */
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #f1f5f9; color: var(--dark); }

        /* Forms & Buttons */
        input, select { padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 4px; margin-right: 10px; }
        .btn { padding: 8px 16px; border-radius: 4px; border: none; cursor: pointer; text-decoration: none; font-size: 0.9rem; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-success { background: var(--success); color: white; }
        .badge { padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; }
        .bg-info { background: #0ea5e9; color: white; }
    </style>
</head>
<body>
    <div class="sidebar">
    <h2>Inventaris UKK</h2>
    <a href="{{ route('categories.index') }}">Categories</a>
    <a href="{{ route('items.index') }}">Items</a>

    <div style="padding: 10px 20px; color: #64748b; font-size: 12px; font-weight: bold; text-transform: uppercase;">
        User Management
    </div>
    <a href="/users/admin" style="padding-left: 40px;">• Data Admin</a>
    <a href="/users/operator" style="padding-left: 40px;">• Data Operator</a>

    <form action="{{ route('logout') }}" method="POST" style="margin-top: 20px; padding: 0 20px;">
        @csrf
        <button type="submit" class="btn btn-danger" style="width: 100%;">Logout</button>
    </form>
</div>

    <div class="main">
        <div class="navbar">
            <span>Welcome, <strong>{{ auth()->user()->name }}</strong> ({{ ucfirst(auth()->user()->role) }})</span>
        </div>
        @yield('content')
    </div>
</body>
</html>
