<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard - Bank Sampah SWSC')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #1a237e;
            --secondary-color: #3f51b5;
            --accent-color: #ffc107;
            --bg-light: #f4f7f9;
        }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-light); }
        
        .sidebar {
            width: 250px; background-color: var(--primary-color); color: #ffffff;
            height: 100vh; position: fixed; top: 0; left: 0; padding-top: 20px;
            transition: transform 0.3s ease; z-index: 100;
        }
        
        .main-content {
            margin-left: 250px; /* Diperbaiki dari 140px agar tidak menabrak sidebar */
            padding: 40px; transition: margin-left 0.3s ease; min-height: 100vh;
        }

        .sidebar.collapsed { transform: translateX(-250px); }
        .main-content.collapsed { margin-left: 0; }
        
        .sidebar-toggle {
            position: fixed; top: 15px; left: 265px; z-index: 101; cursor: pointer;
            padding: 10px; color: var(--primary-color); background: white;
            border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); transition: left 0.3s ease;
        }
        .sidebar-toggle.collapsed { left: 15px; }

        .sidebar a, .dropdown-btn {
            color: #ffffff; padding: 15px 20px; text-decoration: none; display: block;
            border-left: 5px solid transparent; transition: all 0.2s; cursor: pointer;
            background: none; border: none; width: 100%; text-align: left;
        }
        .sidebar a:hover, .sidebar a.active, .dropdown-btn:hover {
            background-color: var(--secondary-color); border-left: 5px solid var(--accent-color); color: #ffffff;
        }

        /* Style Khusus Dropdown Sidebar */
        .dropdown-container {
            display: none;
            background-color: rgba(0, 0, 0, 0.2);
        }
        .dropdown-container a {
            padding-left: 50px !important;
            font-size: 0.9rem;
        }
        .fa-caret-down { float: right; padding-top: 5px; }

        @media (max-width: 767px) {
            .main-content { margin-left: 0; }
            .sidebar { transform: translateX(-250px); }
            .sidebar-toggle { left: 15px; }
        }
    </style>
    @yield('styles')
</head>
<body>

<div class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></div>

<div class="sidebar d-md-block" id="sidebar">
    <div class="text-center mb-4">
        <i class="fas fa-recycle fa-2x text-warning mb-3"></i>
        <h5 class="fw-bold text-white">BANK SAMPAH SWSC</h5>
        <hr class="mx-3 border-light">
    </div>
    
    <a href="{{ route('index') }}" class="{{ request()->routeIs('index') ? 'active' : '' }}"><i class="fas fa-chart-line me-2"></i> Dashboard</a>
    <a href="{{ route('nasabah') }}" class="{{ request()->routeIs('nasabah') ? 'active' : '' }}"><i class="fas fa-users me-2"></i> Data Nasabah</a>
    <a href="{{ route('sampah') }}" class="{{ request()->routeIs('sampah') ? 'active' : '' }}"><i class="fas fa-trash-alt me-2"></i> Data Sampah</a>
    
    <button class="dropdown-btn {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
        <i class="fas fa-file-alt me-2"></i> Laporan
        <i class="fa fa-caret-down"></i>
    </button>
    <div class="dropdown-container" style="{{ request()->routeIs('laporan.*') ? 'display: block;' : '' }}">
        <a href="{{ route('laporan.sampah') }}" class="{{ request()->routeIs('laporan.sampah') ? 'active' : '' }}">Data Sampah</a>
        <a href="{{ route('laporan.penimbangan') }}" class="{{ request()->routeIs('laporan.penimbangan') ? 'active' : '' }}">Penimbangan</a>
    </div>
    
    <a href="{{ route('transaksi') }}" class="{{ request()->routeIs('transaksi') ? 'active' : '' }}">
        <i class="fas fa-money-bill-wave me-2"></i> Transaksi
    </a>
    
    <div style="position: absolute; bottom: 20px; width: 100%;">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="text-white text-decoration-none p-3 d-block w-100 border-0" style="background: #e57373; text-align: left;">
                <i class="fas fa-sign-out-alt me-2"></i> Log Out
            </button>
        </form>
    </div>
</div>

<div class="main-content" id="mainContent">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle Sidebar
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    const sidebarToggle = document.getElementById('sidebarToggle');

    sidebarToggle.addEventListener('click', function() {
        sidebar.classList.toggle('collapsed');
        mainContent.classList.toggle('collapsed');
        sidebarToggle.classList.toggle('collapsed');
    });

    // Dropdown Logic
    var dropdown = document.getElementsByClassName("dropdown-btn");
    for (var i = 0; i < dropdown.length; i++) {
        dropdown[i].addEventListener("click", function() {
            this.classList.toggle("active");
            var dropdownContent = this.nextElementSibling;
            if (dropdownContent.style.display === "block") {
                dropdownContent.style.display = "none";
            } else {
                dropdownContent.style.display = "block";
            }
        });
    }
</script>
@yield('scripts')
</body>
</html>