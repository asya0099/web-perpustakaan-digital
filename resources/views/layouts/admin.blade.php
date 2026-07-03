<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Digital Library</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* --- RESET & GLOBAL STYLE --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #f8f9fa;
            display: flex;
            min-height: 100vh;
        }

        /* --- SIDEBAR STYLE --- */
        .sidebar {
            width: 260px;
            background-color: white;
            border-right: 1px solid #eef2f5;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 24px;
            font-size: 20px;
            font-weight: 700;
            color: #c95b91;
            border-bottom: 1px solid #f8f9fa;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 14px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex-grow: 1;
        }

        .sidebar-item a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #5c6b73;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .sidebar-item a:hover, .sidebar-item.active a {
            background-color: #fff0f5;
            color: #c95b91;
            font-weight: 600;
        }

        .sidebar-item a i {
            font-size: 16px;
            width: 20px;
        }

        .logout-form {
            margin-top: auto;
        }

        .logout-btn {
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
            padding: 0;
        }

        /* --- MAIN CONTENT AREA --- */
        .main-content {
            margin-left: 260px;
            flex-grow: 1;
            padding: 40px;
            width: calc(100% - 260px);
        }

        .header-content {
            margin-bottom: 30px;
        }

        .header-title {
            font-size: 24px;
            color: #2d3748;
            font-weight: 700;
            margin-bottom: 5px;
        }

        /* --- GLOBAL COMPONENTS (Card, Button, Alert) --- */
        .card-custom {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.01);
            padding: 24px;
            border: 1px solid #f1f5f9;
        }

        .btn-pink {
            background-color: #c95b91;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: opacity 0.2s;
        }

        .btn-pink:hover {
            opacity: 0.9;
        }

        .alert-success {
            background-color: #def7ec;
            color: #03543f;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar { width: 70px; }
            .sidebar-brand span, .sidebar-item a span { display: none; }
            .main-content { margin-left: 70px; width: calc(100% - 70px); }
        }
    </style>
    @yield('styles')
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-book-reader"></i> <span>Admin Panel</span>
        </div>
        <ul class="sidebar-menu">
            <li class="sidebar-item {{ Request::is('admin/dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}"><i class="fas fa-chart-pie"></i> <span>Dashboard</span></a>
            </li>
            
            <li class="sidebar-item {{ Request::is('admin/books*') ? 'active' : '' }}">
                <a href="{{ route('admin.books.index') }}"><i class="fas fa-book"></i> <span>Kelola Buku</span></a>
            </li>
            
            <li class="sidebar-item {{ Request::is('admin/categories*') ? 'active' : '' }}">
                <a href="{{ route('admin.categories.index') }}"><i class="fas fa-tags"></i> <span>Kategori</span></a>
            </li>
            
            <li class="sidebar-item {{ Request::is('admin/borrowings*') ? 'active' : '' }}">
                <a href="{{ route('admin.borrowings') }}"><i class="fas fa-exchange-alt"></i> <span>Peminjaman</span></a>
            </li>
            
            <li class="sidebar-item {{ Request::is('admin/users*') ? 'active' : '' }}">
                <a href="{{ route('admin.users.index') }}"><i class="fas fa-users"></i> <span>User</span></a>
            </li>
            
            <li class="sidebar-item {{ Request::is('admin/reports*') ? 'active' : '' }}">
                <a href="{{ route('admin.reports.index') }}"><i class="fas fa-file-alt"></i> <span>Laporan</span></a>
            </li>
            
            <li class="sidebar-item logout-form">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <a style="color: #e53e3e;"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
                    </button>
                </form>
            </li>
        </ul>
    </div>

    <div class="main-content">
        @if(session('success'))
            <div class="alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>

    @yield('scripts')
</body>
</html>