<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Skin Care</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<style>
    body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; }

    /* Sidebar */
    .sidebar {
        width: 220px;
        position: fixed; /* Fixed to left */
        top: 0;
        left: 0;
        height: 100vh;
        background: #343a40;
        color: #fff;
        display: flex;
        flex-direction: column;
        padding-top: 20px;
    }
    .sidebar h3 {
        font-size: 1.5rem;
        border-bottom: 1px solid #495057;
        text-align: center;
        padding-bottom: 10px;
        margin-bottom: 10px;
    }
    .sidebar a {
        color: #fff;
        display: flex;
        align-items: center;
        padding: 12px 20px;
        text-decoration: none;
        border-radius: 5px;
        margin: 5px 10px;
        transition: 0.2s;
    }
    .sidebar a i { margin-right: 10px; }
    .sidebar a:hover, .sidebar a.active { background: #495057; color: #fff; }

    /* Content */
    .content {
        margin-left: 220px; /* same as sidebar width */
        padding: 20px;
        width: calc(100% - 220px); /* fill remaining width */
    }

    /* Navbar */
    .navbar { box-shadow: 0 2px 4px rgba(0,0,0,0.1); }

</style>
</head>
<body>

<div class="sidebar p-3">
   <!-- Admin Profile -->
<div class="admin-profile mb-4 p-3  bg-secondary rounded d-flex align-items-center">
    <div class="me-3">
        <!-- Icon Avatar -->
        <i class="bi bi-person-circle text-white" style="font-size: 36px;"></i>
    </div>
    <div>
        <h6 class="mb-0 text-white">AashikaPanta</h6>
        <small class="text-light">Admin</small>
    </div>
</div>
    <!-- Sidebar Links -->
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="{{ route('products.index') }}" class="{{ request()->is('admin/products*') ? 'active' : '' }}">
        <i class="bi bi-box-seam"></i> Products
    </a>

    <a href="{{ route('users.index') }}" class="{{ request()->is('admin/users*') ? 'active' : '' }}">
        <i class="bi bi-people-fill"></i> Users
    </a>

    <a href="{{ route('doctors.index') }}" class="{{ request()->is('admin/doctors*') ? 'active' : '' }}">
        <i class="bi bi-person-badge-fill"></i> Doctors
    </a>

    <a href="{{ route('recommendations.index') }}" class="{{ request()->is('admin/recommendations*') ? 'active' : '' }}">
        <i class="bi bi-card-checklist"></i> Recommends
    </a>
</div>


<div class="content">
    <nav class="navbar navbar-expand-lg navbar-light bg-white mb-3">
        <div class="container-fluid">
            <span class="navbar-brand">Admin Panel</span>
        </div>
    </nav>

    <!-- Main Content -->
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
