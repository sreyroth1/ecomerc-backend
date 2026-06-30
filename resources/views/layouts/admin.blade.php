<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .sidebar { width: 250px; height: 100vh; position: fixed; background: #343a40; padding-top: 20px; }
        .sidebar a { display: block; color: #fff; padding: 12px 20px; text-decoration: none; }
        .sidebar a:hover { background: #495057; }
        .content { margin-left: 250px; padding: 20px; }
        .navbar-custom { margin-left: 250px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="text-white text-center mb-4">Admin Panel</h4>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.categories.index') }}">Categories</a>
        <a href="{{ route('admin.products.index') }}">Products</a>
        <a href="{{ route('admin.orders.index') }}">Orders</a>
        <a href="{{ route('admin.users.index') }}">Users</a>
        <form action="{{ route('logout') }}" method="POST" class="mt-3 px-3">
            @csrf
            <button class="btn btn-danger w-100">Logout</button>
        </form>
    </div>
    <nav class="navbar navbar-light bg-white shadow navbar-custom">
        <div class="container-fluid">
            <span class="navbar-brand">Welcome, {{ auth()->user()->name }}</span>
        </div>
    </nav>
    <div class="content">
        @yield('content')
    </div>
</body>
</html>