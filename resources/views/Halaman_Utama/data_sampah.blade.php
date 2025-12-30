<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Sampah - Bank Sampah SWSC</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <meta name="csrf-token" content="{{ csrf_token() }}"> 
    
    <style>
        :root {
            --primary-color: #1a237e; /* Navy Blue */
            --secondary-color: #3f51b5; /* Indigo */
            --bg-light: #f4f7f9;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
        }
        .sidebar {
            width: 250px;
            background-color: var(--primary-color);
            color: #ffffff;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
            transition: transform 0.3s ease;
            z-index: 100;
        }
        .main-content {
            margin-left: 250px;
            padding: 30px;
            transition: margin-left 0.3s ease;
        }
        .sidebar.collapsed {
            transform: translateX(-250px);
        }
        .main-content.collapsed {
            margin-left: 0;
        }
        .sidebar-toggle {
            position: fixed;
            top: 15px;
            left: 265px;
            z-index: 101;
            cursor: pointer;
            padding: 10px;
            color: var(--primary-color);
            background: white;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: left 0.3s ease;
        }
        .sidebar-toggle.collapsed {
            left: 15px;
        }
        .sidebar a {
            color: #ffffff;
            padding: 15px 20px;
            text-decoration: none;
            display: block;
            border-left: 5px solid transparent;
            transition: all 0.2s;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: var(--secondary-color);
            border-left: 5px solid #ffc107;
            color: #ffffff;
        }
        .card-data {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            padding: 20px;
            background-color: white;
        }
        .btn-primary-custom {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            color: white;
            transition: background-color 0.3s;
        }
        .btn-primary-custom:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        .btn-search-custom {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 8px;
        }
        .action-btns .btn {
            padding: 5px 10px;
            font-size: 0.8rem;
            margin-right: 5px;
        }

        @media (max-width: 767px) {
            .main-content {
                margin-left: 0;
                padding-top: 20px;
            }
            .sidebar {
                transform: translateX(-250px);
            }
            .sidebar.collapsed {
                 transform: translateX(0);
            }
            .sidebar-toggle {
                display: block;
                left: 15px;
            }
            .sidebar-toggle.collapsed {
                left: 265px;
            }
            .table-responsive table {
                min-width: 800px;
            }
        }
    </style>
</head>
<body>

<div class="sidebar-toggle" id="sidebarToggle">
    <i class="fas fa-bars"></i>
</div>

<div class="sidebar d-md-block" id="sidebar">
    <div class="text-center mb-4">
        <i class="fas fa-recycle fa-2x text-warning mb-3"></i>
        <h5 class="fw-bold text-white">BANK SAMPAH SWSC</h5>
        <hr class="mx-3 border-light">
    </div>
    
    <a href="{{ route('index') }}" class="{{ request()->routeIs('index') ? 'active' : '' }}">
        <i class="fas fa-chart-line me-2"></i> Dashboard
    </a>
    
    <a href="{{ route('nasabah') }}" class="{{ request()->routeIs('nasabah*') ? 'active' : '' }}">
        <i class="fas fa-users me-2"></i> Data Nasabah
    </a>
    
    <a href="{{ route('sampah') }}" class="{{ request()->routeIs('sampah*') ? 'active' : '' }}">
        <i class="fas fa-trash-alt me-2"></i> Data Sampah
    </a>
    
    <button class="dropdown-btn {{ request()->routeIs('laporan.*') ? 'active' : '' }}" 
            style="background: none; border: none; color: white; width: 100%; text-align: left; padding: 10px 15px; display: block;">
        <i class="fas fa-file-alt me-2"></i> Laporan
        <i class="fa fa-caret-down float-end mt-1"></i>
    </button>

    <div class="dropdown-container" style="display: {{ request()->routeIs('laporan.*') ? 'block' : 'none' }}; background: rgba(0,0,0,0.1); padding-left: 20px;">
        <a href="{{ route('laporan.sampah') }}" class="d-block py-2 text-white text-decoration-none">
            <i class="fas fa-table me-2"></i> Data Sampah
        </a>
        <a href="{{ route('laporan.penimbangan') }}" class="d-block py-2 text-white text-decoration-none">
            <i class="fas fa-weight me-2"></i> Penimbangan
        </a>
    </div>
    
    <a href="{{ route('transaksi') }}" class="{{ request()->routeIs('transaksi*') ? 'active' : '' }}">
        <i class="fas fa-exchange-alt me-2"></i> Transaksi
    </a> 

    <div style="position: absolute; bottom: 20px; width: 100%;">
        <form action="{{ route('logout') }}" method="POST">
            @csrf 
            <button type="submit" class="text-white text-decoration-none p-3 d-block w-100 border-0" 
                    style="background: #e57373; text-align: left;">
                <i class="fas fa-sign-out-alt me-2"></i> Log Out
            </button>
        </form>
    </div>
</div>

<div class="main-content" id="mainContent">
    <h1 class="mb-4 text-dark fw-bold">Data Sampah</h1>

    <div class="d-flex justify-content-end align-items-center mb-4">
        <form class="d-flex align-items-center" id="searchForm"> 
            <input class="form-control me-2 py-2" type="search" placeholder="Cari Kode atau Kategori..." aria-label="Search" style="width: 250px;" id="searchInput">
            <button class="btn btn-search-custom" type="submit">
                <i class="fas fa-search"></i> Cari
            </button>
        </form>
    </div>

   <div class="card-data">
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="bg-light">
                <tr>
                    <th class="text-primary">No</th>
                    <th class="text-primary">Kode</th> 
                    <th class="text-primary">Kategori</th> 
                    <th class="text-primary">Barang</th> 
                    <th class="text-primary text-end">Harga (Per Kg)</th>
                    <th class="text-primary text-center">
                        <button class="btn btn-sm btn-primary-custom fw-bold" data-bs-toggle="modal" data-bs-target="#modalSampah" onclick="resetModal()">
                            <i class="fas fa-plus me-1"></i> Tambah Sampah 
                        </button>
                    </th>
                </tr>
            </thead>
            <tbody id="tableBodySampah">
                </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalSampah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle"><i class="fas fa-plus-circle me-2"></i> Tambah Data Sampah</h5> 
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formSampah">
                <input type="hidden" id="sampah_id" name="id">

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="kode" class="form-label fw-bold">Kode Sampah <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="kode" name="kode" placeholder="Contoh: PLS001" required>
                    </div>

                    <div class="mb-3">
                        <label for="kategori" class="form-label fw-bold">Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="kategori" name="kategori" 
                               placeholder="Contoh: Plastik" 
                               onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || event.charCode == 32"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="barang" class="form-label fw-bold">Barang <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="barang" name="barang" rows="3" 
                                  placeholder="Contoh: Botol Mineral, Ember"
                                  onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || event.charCode == 32 || event.charCode == 44"
                                  required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="harga_per_kg" class="form-label fw-bold">Harga Beli (Per Kg) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control" id="harga_per_kg" name="harga_per_kg" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom fw-bold" id="submitButton">Simpan Data</button> 
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const tableBodySampah = document.getElementById('tableBodySampah');
    const formSampah = document.getElementById('formSampah');
    const modalTitle = document.getElementById('modalTitle');
    const submitButton = document.getElementById('submitButton');
    
    const sampah_id = document.getElementById('sampah_id');
    const inputKode = document.getElementById('kode');
    const inputKategori = document.getElementById('kategori');
    const inputBarang = document.getElementById('barang');
    const inputHargaPerKg = document.getElementById('harga_per_kg');
    
    const searchInput = document.getElementById('searchInput');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    function formatRupiah(number) {
        if (number === null || isNaN(number)) return 'Rp 0';
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(number);
    }
    
    function resetModal() {
        formSampah.reset();
        sampah_id.value = '';
        inputKode.readOnly = false;
        modalTitle.innerHTML = '<i class="fas fa-plus-circle me-2"></i> Tambah Data Sampah';
        submitButton.innerHTML = '<i class="fas fa-save me-1"></i> Simpan Data';
    }

    function fetchAndRenderData(query = '') {
        let apiUrlGet = '{{ url("/master/sampah") }}'; 
        if (query) apiUrlGet += `?search=${encodeURIComponent(query)}`;

        tableBodySampah.innerHTML = '<tr><td colspan="6" class="text-center text-primary"><i class="fas fa-spinner fa-spin me-2"></i>Memuat...</td></tr>';
        
        fetch(apiUrlGet)
            .then(res => res.json())
            .then(data => {
                let html = '';
                if (!data || data.length === 0) {
                    html = `<tr><td colspan="6" class="text-center text-muted">Data tidak ditemukan.</td></tr>`;
                } else {
                    data.forEach((item, index) => {
                        html += `
                            <tr>
                                <td>${index + 1}</td>
                                <td class="fw-bold text-dark">${item.kode}</td>
                                <td>${item.kategori}</td>
                                <td>${item.barang || '-'}</td>
                                <td class="text-end">${formatRupiah(item.harga_per_kg)}</td>
                                <td class="text-center action-btns">
                                    <button class="btn btn-sm btn-info text-white" onclick="handleEdit(${item.id})">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="handleDelete(${item.id})"> 
                                        <i class="fas fa-trash-alt"></i> Hapus
                                    </button>
                                </td>
                            </tr>`;
                    });
                }
                tableBodySampah.innerHTML = html;
            });
    }

    function handleEdit(id) {
        resetModal();
        fetch(`{{ url("/master/sampah") }}/${id}`)
            .then(res => res.json())
            .then(data => {
                sampah_id.value = data.id;
                inputKode.value = data.kode;
                inputKode.readOnly = true; 
                inputKategori.value = data.kategori;
                inputBarang.value = data.barang || '';
                inputHargaPerKg.value = data.harga_per_kg;

                modalTitle.innerHTML = `<i class="fas fa-edit me-2"></i> Edit Sampah: ${data.kode}`;
                submitButton.innerHTML = '<i class="fas fa-sync me-1"></i> Update Data';
                new bootstrap.Modal(document.getElementById('modalSampah')).show();
            });
    }
    
    function handleDelete(id) {
        if (!confirm("Hapus data ini secara permanen?")) return;

        fetch(`{{ url("/master/sampah") }}/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken }
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            fetchAndRenderData(searchInput.value.trim());
        });
    }

    formSampah.addEventListener('submit', function(e) {
        e.preventDefault();
        const id = sampah_id.value;
        const isUpdate = !!id;
        const url = isUpdate ? `{{ url("/master/sampah/update") }}/${id}` : `{{ url("/master/sampah") }}`;
        
        fetch(url, {
            method: isUpdate ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({
                kode: inputKode.value,
                kategori: inputKategori.value,
                barang: inputBarang.value,
                harga_per_kg: inputHargaPerKg.value
            })
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            const modalElement = document.getElementById('modalSampah');
            const modalInstance = bootstrap.Modal.getInstance(modalElement);
            if (modalInstance) modalInstance.hide();
            fetchAndRenderData();
        });
    });

    document.getElementById('searchForm').addEventListener('submit', function(e) {
        e.preventDefault();
        fetchAndRenderData(searchInput.value.trim());
    });

    document.addEventListener('DOMContentLoaded', () => fetchAndRenderData());

    document.getElementById('sidebarToggle').addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('collapsed');
        document.getElementById('mainContent').classList.toggle('collapsed');
        document.getElementById('sidebarToggle').classList.toggle('collapsed');
    });

    /* Loop melalui semua tombol dropdown untuk toggle antara sembunyi dan tampil */
    var dropdown = document.getElementsByClassName("dropdown-btn");
    var i;

    for (i = 0; i < dropdown.length; i++) {
        dropdown[i].addEventListener("click", function() {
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