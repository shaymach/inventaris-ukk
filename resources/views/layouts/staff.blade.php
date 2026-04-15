<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Panel - Inventaris</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { margin: 0; font-family: 'Inter', sans-serif; display: flex; background: #f1f5f9; }

        /* SIDEBAR STAFF */
        .sidebar { width: 260px; height: 100vh; background: #0f172a; color: white; position: fixed; transition: all 0.3s; }
        .brand { padding: 25px; font-size: 20px; font-weight: bold; color: #3b82f6; border-bottom: 1px solid #1e293b; }

        .nav-group { padding: 15px 0; }
        .nav-item { padding: 12px 25px; display: flex; align-items: center; color: #94a3b8; text-decoration: none; transition: 0.2s; border-left: 4px solid transparent; }
        .nav-item i { width: 25px; font-size: 18px; }
        .nav-item:hover, .nav-item.active { background: #1e293b; color: white; border-left-color: #3b82f6; }

        /* SUB-SIDEBAR (Dropdown) */
        .submenu { display: none; background: #1e293b; list-style: none; padding: 0; }
        .submenu a { padding: 10px 25px 10px 50px; display: block; color: #94a3b8; text-decoration: none; font-size: 14px; }
        .submenu a:hover { color: white; }
        .has-submenu:hover .submenu { display: block; }

        /* CONTENT AREA */
        .main-content { margin-left: 260px; width: calc(100% - 260px); min-height: 100vh; }
        .top-bar { background: white; padding: 15px 30px; display: flex; justify-content: flex-end; align-items: center; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
        .container { padding: 30px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand"><i class="fas fa-tools"></i> STAFF PANEL</div>

        <div class="nav-group">
            <a href="{{ route('dashboard') }}" class="nav-item {{ Request::is('dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> Dashboard
            </a>

            <a href="{{ route('items.index') }}" class="nav-item {{ Request::is('items*') ? 'active' : '' }}">
                <i class="fas fa-boxes"></i> Items Stock
            </a>

            <a href="{{ route('lending.index') }}" class="nav-item {{ Request::is('lending*') ? 'active' : '' }}">
                <i class="fas fa-hand-holding-heart"></i> Lending (Pinjam)
            </a>

            <div class="has-submenu">
                <a href="#" class="nav-item">
                    <i class="fas fa-user-circle"></i> User Account <i class="fas fa-chevron-down" style="margin-left: auto; font-size: 12px;"></i>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="{{ route('users.edit', auth()->user()->id) }}">
                            <i class="fas fa-user-edit"></i> Edit Profile
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="main-content">
        <header class="top-bar">
            <div style="margin-right: 20px;">Staff: <strong>{{ auth()->user()->name }}</strong></div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" style="background:#ef4444; color:white; border:none; padding:8px 15px; border-radius:6px; cursor:pointer;">Logout</button>
            </form>
        </header>

        <div class="container">
            @yield('content')
        </div>
    </div>

</body>
</html>
