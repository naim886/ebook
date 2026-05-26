<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin - Ebook Store')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { background: #f5f5f5; }
        .sidebar { background: #1a1a1a; min-height: 100vh; position: fixed; left: 0; top: 0; width: 250px; padding-top: 1rem; }
        .sidebar a { color: #fff; text-decoration: none; padding: 12px 20px; display: block; border-left: 3px solid transparent; transition: all 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #333; border-left-color: #0d6efd; }
        .main-content { margin-left: 250px; padding: 20px; }
        .card { box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); border: none; }
        .stat-card { padding: 20px; text-align: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .table-hover tbody tr:hover { background: #f8f9fa; }
    </style>
</head>
<body>
<div class="sidebar">
    <h5 class="px-3 text-white mb-3">Admin Panel</h5>
    <a href="{{ route('admin.dashboard') }}" class="@if(request()->route()->getName() === 'admin.dashboard') active @endif"><i class="bi bi-house"></i> Dashboard</a>
    <a href="{{ route('admin.books.index') }}" class="@if(str_contains(request()->route()->getName(), 'books')) active @endif"><i class="bi bi-book"></i> Books</a>
    <a href="{{ route('admin.categories.index') }}" class="@if(str_contains(request()->route()->getName(), 'categories')) active @endif"><i class="bi bi-tags"></i> Categories</a>
    <a href="{{ route('admin.orders.index') }}" class="@if(str_contains(request()->route()->getName(), 'orders')) active @endif"><i class="bi bi-bag"></i> Orders</a>
    <hr class="bg-secondary">
    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-sm btn-danger w-100 mx-3">Logout</button>
    </form>
</div>

<div class="main-content">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('info'))
    <div class="alert alert-info alert-dismissible fade show">{{ session('info') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
