<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan Sekolah Digital')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1a56db;
            --primary-dark: #1e429f;
            --sidebar-width: 260px;
            --navbar-height: 64px;
        }
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f8fafc; color: #1e293b; }

        /* SIDEBAR */
        .sidebar {
            position: fixed; top: 0; left: 0; height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #1e3a8a 0%, #1e429f 50%, #1a56db 100%);
            z-index: 1000; transition: transform 0.3s ease; overflow-y: auto;
        }
        .sidebar-brand { padding: 20px 24px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-brand h5 { color: #fff; font-weight: 700; font-size: 1rem; margin: 0; line-height: 1.3; }
        .sidebar-brand small { color: rgba(255,255,255,0.6); font-size: 0.72rem; }
        .sidebar-nav { padding: 16px 0; }
        .nav-section-title {
            color: rgba(255,255,255,0.4); font-size: 0.7rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.1em; padding: 8px 24px 4px;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.75); padding: 10px 24px;
            display: flex; align-items: center; gap: 12px;
            font-size: 0.875rem; font-weight: 500;
            transition: all 0.2s; text-decoration: none; position: relative;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,0.12); }
        .sidebar .nav-link.active::before {
            content: ''; position: absolute; left: 0; top: 0; bottom: 0;
            width: 3px; background: #60a5fa; border-radius: 0 2px 2px 0;
        }
        .sidebar .nav-link i { width: 20px; text-align: center; font-size: 1rem; flex-shrink: 0; }

        /* MAIN */
        .main-wrapper {
            margin-left: var(--sidebar-width); min-height: 100vh;
            display: flex; flex-direction: column; transition: margin-left 0.3s;
        }
        .topbar {
            height: var(--navbar-height); background: #fff;
            border-bottom: 1px solid #e2e8f0; padding: 0 24px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 900;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .topbar-left { display: flex; align-items: center; gap: 16px; }
        .hamburger { display: none; background: none; border: none; font-size: 1.3rem; color: #64748b; cursor: pointer; }
        .topbar-title { font-size: 1rem; font-weight: 600; color: #1e293b; }
        .user-badge {
            display: flex; align-items: center; gap: 10px;
            background: #f1f5f9; border: 1px solid #e2e8f0;
            border-radius: 40px; padding: 6px 14px 6px 8px;
            cursor: pointer; text-decoration: none;
        }
        .user-avatar {
            width: 32px; height: 32px; border-radius: 50%;
            background: var(--primary); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.8rem; font-weight: 600; flex-shrink: 0;
        }
        .user-info small { display: block; color: #64748b; font-size: 0.7rem; }
        .user-info span { font-size: 0.82rem; font-weight: 600; color: #1e293b; }

        /* PAGE */
        .page-content { padding: 24px; flex: 1; }

        /* CARDS */
        .card { border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); }
        .card-header { background: #fff; border-bottom: 1px solid #e2e8f0; padding: 16px 20px; border-radius: 12px 12px 0 0 !important; }
        .card-title { font-size: 0.95rem; font-weight: 600; color: #1e293b; margin: 0; }

        /* STAT CARDS */
        .stat-card { border-radius: 12px; padding: 20px; border: none; color: #fff; position: relative; overflow: hidden; }
        .stat-card::after { content: ''; position: absolute; right: -20px; bottom: -20px; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%; }
        .stat-card .icon { width: 48px; height: 48px; border-radius: 10px; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 1.3rem; margin-bottom: 16px; }
        .stat-card h3 { font-size: 1.8rem; font-weight: 700; margin: 0; }
        .stat-card p { margin: 4px 0 0; opacity: 0.85; font-size: 0.85rem; }
        .bg-blue-gradient   { background: linear-gradient(135deg, #1a56db, #3b82f6); }
        .bg-green-gradient  { background: linear-gradient(135deg, #0e9f6e, #34d399); }
        .bg-purple-gradient { background: linear-gradient(135deg, #6366f1, #a78bfa); }
        .bg-orange-gradient { background: linear-gradient(135deg, #f59e0b, #fbbf24); }

        /* TABLES */
        .table { font-size: 0.875rem; }
        .table thead th { background: #f8fafc; font-weight: 600; color: #64748b; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.04em; border-bottom: 2px solid #e2e8f0; padding: 12px 16px; }
        .table tbody td { padding: 12px 16px; vertical-align: middle; border-color: #f1f5f9; }
        .table tbody tr:hover { background: #f8fafc; }

        /* MISC */
        .badge { font-size: 0.72rem; padding: 4px 10px; border-radius: 20px; font-weight: 500; }
        .btn { font-size: 0.85rem; font-weight: 500; border-radius: 8px; padding: 8px 16px; }
        .btn-sm { padding: 5px 10px; font-size: 0.78rem; border-radius: 6px; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        .form-control, .form-select { border-radius: 8px; border: 1px solid #cbd5e1; font-size: 0.875rem; padding: 9px 14px; transition: all 0.2s; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(26,86,219,0.1); }
        .form-label { font-weight: 500; font-size: 0.85rem; color: #374151; margin-bottom: 6px; }
        .alert { border-radius: 10px; border: none; font-size: 0.875rem; padding: 12px 16px; }
        .book-cover { width: 40px; height: 52px; background: linear-gradient(135deg,#dbeafe,#bfdbfe); border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; color: #1d4ed8; flex-shrink: 0; }
        .empty-state { text-align: center; padding: 48px 24px; }
        .empty-state i { font-size: 3rem; color: #cbd5e1; margin-bottom: 16px; }
        .empty-state h6 { color: #64748b; font-weight: 600; }
        .empty-state p { color: #94a3b8; font-size: 0.875rem; }

        /* RESPONSIVE */
        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 999; }
        .sidebar-overlay.show { display: block; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .hamburger { display: block; }
            .page-content { padding: 16px; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="d-flex align-items-center gap-2 mb-1">
            <div style="width:36px;height:36px;background:rgba(255,255,255,0.2);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="fas fa-book-open text-white"></i>
            </div>
            <div>
                <h5>Perpustakaan<br>Sekolah Digital</h5>
                <small>Sistem Informasi</small>
            </div>
        </div>
    </div>
    <nav class="sidebar-nav">
        @if(auth()->check() && auth()->user()->role == 'admin')
            <div class="nav-section-title">Admin Menu</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="{{ route('admin.buku.index') }}" class="nav-link {{ request()->routeIs('admin.buku.*') ? 'active' : '' }}">
                <i class="fas fa-book"></i> Kelola Data Buku
            </a>
            <a href="{{ route('admin.transaksi.index') }}" class="nav-link {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}">
                <i class="fas fa-exchange-alt"></i> Transaksi
            </a>
            <a href="{{ route('admin.anggota.index') }}" class="nav-link {{ request()->routeIs('admin.anggota.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Kelola Anggota
            </a>
        @elseif(auth()->check() && auth()->user()->role == 'siswa')
            <div class="nav-section-title">Siswa Menu</div>
            <a href="{{ route('siswa.dashboard') }}" class="nav-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a href="{{ route('siswa.peminjaman.index') }}" class="nav-link {{ request()->routeIs('siswa.peminjaman.*') ? 'active' : '' }}">
                <i class="fas fa-book-reader"></i> Peminjaman Buku
            </a>
            <a href="{{ route('siswa.pengembalian.index') }}" class="nav-link {{ request()->routeIs('siswa.pengembalian.*') ? 'active' : '' }}">
                <i class="fas fa-undo"></i> Pengembalian Buku
            </a>
        @endif
        <div class="nav-section-title mt-3">Akun</div>
        <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i> Keluar
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    </nav>
</aside>

<div class="main-wrapper">
    <header class="topbar">
        <div class="topbar-left">
            <button class="hamburger" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
            <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
        </div>
        <div class="topbar-right">
            @auth
            <div class="dropdown">
                <a href="#" class="user-badge" data-bs-toggle="dropdown">
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->nama_anggota ?? 'U', 0, 1)) }}</div>
                    <div class="user-info">
                        <span>{{ auth()->user()->nama_anggota ?? 'User' }}</span>
                        <small>{{ ucfirst(auth()->user()->role) }}</small>
                    </div>
                    <i class="fas fa-chevron-down ms-1 text-muted" style="font-size:0.7rem"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                    <li><a class="dropdown-item text-danger" href="#"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt me-2"></i>Keluar
                    </a></li>
                </ul>
            </div>
            @endauth
        </div>
    </header>

    <main class="page-content">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show');
    document.getElementById('sidebarOverlay').classList.toggle('show');
}
</script>
@stack('scripts')
</body>
</html>