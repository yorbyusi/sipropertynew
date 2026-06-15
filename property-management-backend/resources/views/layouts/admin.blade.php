<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SiProperti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #1e3a8a;
            --secondary: #d4af37;
            --dark: #111827;
            --light: #f3f4f6;
        }
        body { background-color: var(--light); font-family: 'Inter', sans-serif; }
        .sidebar {
            width: 260px; height: 100vh; position: fixed; left: 0; top: 0;
            background-color: var(--dark); color: white; padding: 20px; z-index: 1000;
            overflow-y: auto;
        }
        .main-content { margin-left: 260px; padding: 35px; }
        .nav-link {
            color: rgba(255,255,255,0.65); padding: 10px 14px; border-radius: 10px;
            margin-bottom: 3px; display: flex; align-items: center;
            text-decoration: none; transition: all 0.2s; font-size: 0.92rem;
        }
        .nav-link:hover, .nav-link.active { background-color: var(--primary); color: white; }
        .nav-link i { margin-right: 12px; font-size: 1.1rem; }
        .nav-section-label {
            font-size: 0.7rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 1px; color: rgba(255,255,255,0.3);
            padding: 14px 14px 6px; margin-top: 8px;
        }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.08); }
        .stat-card { padding: 25px; transition: transform 0.3s; }
        .stat-card:hover { transform: translateY(-4px); }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem; margin-bottom: 14px;
        }
        .alert { border-radius: 12px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="mb-4 text-center pt-2">
            <div style="font-size:1.6rem;">🏢</div>
            <h5 class="fw-bold mb-0">SiProperti</h5>
            <p class="text-secondary small mb-0">Admin Panel</p>
        </div>

        <nav class="nav flex-column">
            <div class="nav-section-label">Main</div>
            <a href="/admin/dashboard" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="nav-section-label">Management</div>
            <a href="/admin/units" class="nav-link {{ request()->is('admin/units*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> Unit Management
            </a>
            <a href="/admin/tenants" class="nav-link {{ request()->is('admin/tenants*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Tenants
            </a>
            <a href="/admin/bookings" class="nav-link {{ request()->is('admin/bookings*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i> Bookings
            </a>

            <div class="nav-section-label">Finance</div>
            <a href="/admin/billings" class="nav-link {{ request()->is('admin/billings*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Billings
            </a>

            <div class="nav-section-label">Operations</div>
            <a href="/admin/complaints" class="nav-link {{ request()->is('admin/complaints*') ? 'active' : '' }}">
                <i class="bi bi-megaphone"></i> Complaints
            </a>
            <a href="/admin/maintenance" class="nav-link {{ request()->is('admin/maintenance*') ? 'active' : '' }}">
                <i class="bi bi-tools"></i> Maintenance
            </a>

            <div class="mt-4 pt-3 border-top border-secondary">
                <form action="/admin/logout" method="POST" id="logout-form">
                    @csrf
                    <a href="#" class="nav-link text-danger"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </form>
            </div>
        </nav>
    </div>

    <div class="main-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
