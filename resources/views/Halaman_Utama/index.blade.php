<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Bank Sampah SWSC</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #1a237e;
            --secondary-color: #3f51b5;
            --bg-light: #f4f7f9;
        }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-light); }
        .sidebar {
            width: 250px; background-color: var(--primary-color); color: #ffffff;
            height: 100vh; position: fixed; top: 0; left: 0; padding-top: 20px;
            transition: transform 0.3s ease; z-index: 100;
        }
        .main-content { margin-left: 250px; padding: 30px; transition: margin-left 0.3s ease; }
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
            background: none; border-top: none; border-right: none; border-bottom: none; width: 100%; text-align: left;
        }
        .sidebar a:hover, .sidebar a.active, .dropdown-btn:hover {
            background-color: var(--secondary-color); border-left: 5px solid #ffc107; color: #ffffff;
        }

        /* Style untuk Dropdown */
        .dropdown-container { display: none; background-color: rgba(0,0,0,0.1); }
        .dropdown-container a { padding-left: 50px; font-size: 0.9rem; }
        .fa-caret-down { float: right; padding-top: 5px; }

        .card-stats { border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05); transition: transform 0.3s; }
        .header-banner { background-color: var(--secondary-color); color: white; padding: 20px; border-radius: 10px; margin-bottom: 30px; text-align: center; }
        .icon-box { font-size: 2.5rem; color: var(--secondary-color); }

        @media (max-width: 767px) {
            .main-content { margin-left: 0; }
            .sidebar { transform: translateX(-250px); }
            .sidebar-toggle { display: block; left: 15px; }
        }
    </style>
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
    <a href="{{ route('nasabah') }}"><i class="fas fa-users me-2"></i> Data Nasabah</a>
    <a href="{{ route('sampah') }}"><i class="fas fa-trash-alt me-2"></i> Data Sampah</a>
    
    <button class="dropdown-btn">
        <i class="fas fa-file-alt me-2"></i> Laporan
        <i class="fa fa-caret-down"></i>
    </button>
    <div class="dropdown-container" style="{{ request()->routeIs('laporan.*') ? 'display: block;' : '' }}">
        <a href="{{ route('laporan.sampah') }}"><i class="fas fa-table me-2"></i> Data Sampah</a>
        <a href="{{ route('laporan.penimbangan') }}"><i class="fas fa-weight me-2"></i> Penimbangan</a>
    </div>

    <a href="{{ route('transaksi') }}"><i class="fas fa-money-bill-wave me-2"></i> Transaksi</a>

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
    
    <div class="container-fluid mb-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Berhasil!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Gagal!</strong> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
    </div>
    
    @if(request()->routeIs('index'))
    <h1 class="mb-4 text-dark fw-bold">Dashboard Overview</h1>

    <div class="header-banner">
        <h1>SWSC HIJAUAN BUMI</h1>
        <h1>SELAMATKAN MASA DEPAN</h1>
        <p>(SUSTAINABLE WASTE SOLUTIONS CENTER)</p>
        <p>BANK SAMPAH & RUMAH KOMPOS SWSC</p>
    </div>

    <div class="row mb-5">
        <div class="col-md-4 mb-3">
            <div class="card card-stats p-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-user-friends icon-box me-3"></i>
                    <div>
                        <h2 class="fw-bold mb-0">{{ $totalNasabah }}</h2>
                        <p class="text-muted mb-0">Nasabah</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card card-stats p-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-box-open icon-box me-3"></i>
                    <div>
                        <h2 class="fw-bold mb-0">{{ number_format($totalSampah, 1) }} Kg</h2>
                        <p class="text-muted mb-0">Sampah Terkumpul</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card card-stats p-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-file-invoice icon-box me-3"></i>
                    <div>
                        <h2 class="fw-bold mb-0">{{ $totalLaporan }}</h2>
                        <p class="text-muted mb-0">Laporan Baru</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card p-4 shadow-sm">
                <h5 class="fw-bold mb-4 text-secondary">Transaksi Terbaru</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nasabah</th>
                                <th>Tanggal</th>
                                <th>Sampah (Kg)</th>
                                <th>Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksiTerbaru as $t)
                            <tr>
                                <td>{{ $t->nama_nasabah }}</td>
                                <td>{{ \Carbon\Carbon::parse($t->tanggal_transaksi)->translatedFormat('d F Y') }}</td>
                                <td>{{ $t->berat_kg }}</td>
                                <td>Rp {{ number_format(abs($t->nominal_tabungan)) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted">Belum ada transaksi terdata.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif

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

    // Dropdown Sidebar Logic
    var dropdown = document.getElementsByClassName("dropdown-btn");
    var i;

    for (i = 0; i < dropdown.length; i++) {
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
</body>
</html>