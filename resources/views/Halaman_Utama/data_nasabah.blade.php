@extends('layouts.app')

@section('title', 'Data Nasabah - Bank Sampah SWSC')

@section('content')

{{-- Struktur Sidebar/Main-Content (Tetap Sama) --}}
<div class="sidebar-toggle" id="sidebarToggle">
    <i class="fas fa-bars"></i>
</div>

<div class="sidebar d-md-block" id="sidebar">
    <div class="text-center mb-4">
        <i class="fas fa-recycle fa-2x text-warning mb-3"></i>
        <h5 class="fw-bold text-white">BANK SAMPAH SWSC</h5>
        <hr class="mx-3 border-light">
    </div>
    
    <a href="{{ route('index') }}" class="{{ request()->routeIs('index') ? 'active' : '' }}"><i class="fas fa-chart-line me-2"></i> Dashboard</a>
    <a href="{{ route('nasabah') }}" class="active"><i class="fas fa-users me-2"></i> Data Nasabah</a>
    <a href="{{ route('sampah') }}" class="{{ request()->routeIs('sampah') ? 'active' : '' }}"><i class="fas fa-trash-alt me-2"></i> Data Sampah</a>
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
    <a href="{{ route('transaksi') }}" class="{{ request()->routeIs('transaksi') ? 'active' : '' }}"><i class="fas fa-exchange-alt me-2"></i> Transaksi</a>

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


    <h1 class="mb-4 text-dark fw-bold">Data Nasabah</h1>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <button class="btn fw-bold" data-bs-toggle="modal" data-bs-target="#tambahNasabahModal" style="background-color: #4b598d; border-color: #4b598d; color: white;">
            <i class="fas fa-plus me-1"></i> Tambah Nasabah
        </button>
        
        <form class="d-flex align-items-center" method="GET" action="{{ route('nasabah') }}">
            <div class="input-group">
                <input class="form-control py-2" type="search" placeholder="Cari Nama/Alamat..." name="keyword" value="{{ request('keyword') }}" style="width: 250px;">
                <button class="btn btn-dark" type="submit" style="background-color: #4b598d; border-color: #4b598d; color: white;">
                    <i class="fas fa-search me-1"></i> Cari
                </button>
            </div>
        </form>
    </div>

    <div class="card-data">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="bg-light">
                    <tr>
                        <th class="text-primary" style="width: 120px;">No. Induk</th>
                        <th class="text-primary" style="width: 150px;">Nama</th>
                        <th class="text-primary" style="min-width: 200px;">Alamat</th>
                        <th class="text-primary" style="min-width: 130px;">Telepon</th>
                        <th class="text-primary" style="min-width: 180px;">Bank/Rekening</th> 
                        <th class="text-primary text-end" style="width: 100px;">Sampah (Kg)</th> 
                        <th class="text-primary text-end" style="min-width: 100px;">Nominal</th> 
                        <th class="text-primary text-center" style="min-width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($nasabah as $data)
                    <tr>
                        <td class="fw-bold">{{ $data->nomor_induk ?? '-' }}</td>
                        <td>{{ $data->nama_lengkap }}</td>
                        <td>{{ $data->alamat }}</td>
                        <td>{{ $data->nomor_telepon }}</td>
                        <td>
                            @if ($data->nama_bank && $data->nomor_rekening)
                                <span class="fw-bold">{{ $data->nama_bank }}</span> / {{ $data->nomor_rekening }}
                            @else
                                <span class="text-muted small">Belum Ada</span>
                            @endif
                        </td>
                        <td class="text-end">{{ number_format($data->total_berat_kg ?? 0, 0) }}</td> 
                        <td class="text-end">Rp {{ number_format($data->saldo_awal ?? 0, 0, ',', '.') }}</td>
                        <td class="text-center action-btns">
                            <button 
                                class="btn btn-sm btn-info text-white btn-edit" 
                                title="Edit Data"
                                data-bs-toggle="modal" 
                                data-bs-target="#editNasabahModal"
                                data-id="{{ $data->id }}"
                                data-nomor-induk="{{ $data->nomor_induk }}"
                                data-nama="{{ $data->nama_lengkap }}"
                                data-alamat="{{ $data->alamat }}"
                                data-telepon="{{ $data->nomor_telepon }}"
                                data-saldo="{{ $data->saldo_awal }}"
                                data-bank="{{ $data->nama_bank ?? '' }}"
                                data-norek="{{ $data->nomor_rekening ?? '' }}"
                                data-sampah="{{ $data->total_berat_kg ?? 0 }}"> 
                                <i class="fas fa-edit"></i>
                            </button>
                            
                            <button 
                                class="btn btn-sm btn-danger btn-delete" 
                                title="Hapus Data"
                                data-bs-toggle="modal" 
                                data-bs-target="#hapusNasabahModal"
                                data-id="{{ $data->id }}"
                                data-nama="{{ $data->nama_lengkap }}">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-3 text-muted">Tidak ada data nasabah.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH NASABAH --}}
<div class="modal fade" id="tambahNasabahModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #4b598d;">
                <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i> Tambah Nasabah Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formTambahNasabah" action="{{ route('nasabah.store') }}" method="POST">
                    @csrf 
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nomor Induk <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nomor_induk" placeholder="Contoh: NSB-001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        {{-- Input Huruf Saja --}}
                        <input type="text" class="form-control input-huruf" name="nama_lengkap" 
                               pattern="[A-Za-z\s]+" title="Hanya boleh huruf" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat <span class="text-danger">*</span></label>
                        {{-- Input Huruf Saja --}}
                        <textarea class="form-control input-huruf" name="alamat" rows="2" 
                                  pattern="[A-Za-z\s]+" title="Hanya boleh huruf" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                        {{-- Input Angka Saja --}}
                        <input type="text" class="form-control input-angka" name="nomor_telepon" 
                               oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Bank</label>
                            {{-- Input Huruf Saja --}}
                            <input type="text" class="form-control input-huruf" name="nama_bank" 
                                   placeholder="BCA/BRI" pattern="[A-Za-z\s]+" title="Hanya boleh huruf">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. Rekening</label>
                            {{-- Input Angka Saja --}}
                            <input type="text" class="form-control input-angka" name="nomor_rekening"
                                   oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Saldo Awal</label>
                        <input type="number" class="form-control" name="saldo_awal" value="0">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary" form="formTambahNasabah" style="background-color: #4b598d;">Simpan Data</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL EDIT NASABAH --}}
<div class="modal fade" id="editNasabahModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i> Edit Data Nasabah</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formEditNasabah" method="POST">
                    @csrf 
                    @method('PUT') 
                    <input type="hidden" id="editNasabahId" name="id_nasabah">

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nomor Induk</label>
                        <input type="text" class="form-control bg-light" id="editNomorInduk" name="nomor_induk" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control input-huruf" id="editNamaNasabah" name="nama_lengkap" 
                               pattern="[A-Za-z\s]+" title="Hanya boleh huruf" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat <span class="text-danger">*</span></label>
                        <textarea class="form-control input-huruf" id="editAlamatNasabah" name="alamat" rows="2" 
                                  pattern="[A-Za-z\s]+" title="Hanya boleh huruf" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                        <input type="text" class="form-control input-angka" id="editTeleponNasabah" name="nomor_telepon" 
                               oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Bank</label>
                            <input type="text" class="form-control input-huruf" id="editNamaBank" name="nama_bank"
                                   pattern="[A-Za-z\s]+" title="Hanya boleh huruf">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. Rekening</label>
                            <input type="text" class="form-control input-angka" id="editNomorRekening" name="nomor_rekening"
                                   oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Saldo</label>
                            <input type="number" class="form-control" id="editSaldoAwal" name="saldo_awal">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Total Sampah (Kg)</label>
                            <input type="text" class="form-control bg-light" id="editTotalSampah" readonly>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-info text-white" form="formEditNasabah">Simpan Perubahan</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL HAPUS NASABAH --}}
<div class="modal fade" id="hapusNasabahModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <p>Hapus nasabah <strong id="nasabahNamaHapus"></strong>?</p>
                <form id="formHapusNasabah" method="POST" style="display: none;">
                    @csrf 
                    @method('DELETE') 
                </form>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger" form="formHapusNasabah">Ya, Hapus!</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Sidebar Logic
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    const sidebarToggle = document.getElementById('sidebarToggle');
    
    sidebarToggle.addEventListener('click', function() {
        sidebar.classList.toggle('collapsed');
        mainContent.classList.toggle('collapsed');
        const icon = sidebarToggle.querySelector('i');
        icon.classList.toggle('fa-bars');
        icon.classList.toggle('fa-arrow-right');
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

    document.addEventListener('DOMContentLoaded', function() {
        
        // --- VALIDASI REAL-TIME HURUF SAJA ---
        document.querySelectorAll('.input-huruf').forEach(input => {
            input.addEventListener('keypress', function(e) {
                // Hanya izinkan huruf (A-Z, a-z) dan spasi
                const charCode = e.which ? e.which : e.keyCode;
                if (!((charCode >= 65 && charCode <= 90) || (charCode >= 97 && charCode <= 122) || charCode === 32)) {
                    e.preventDefault();
                }
            });
            
            // Mencegah paste angka
            input.addEventListener('input', function() {
                this.value = this.value.replace(/[^A-Za-z\s]/g, '');
            });
        });

        // 1. TAMBAH NASABAH
        document.getElementById('formTambahNasabah').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());

            fetch(this.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': formData.get('_token')
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(res => {
                if (res.success) {
                    alert(res.success);
                    window.location.reload();
                } else {
                    alert('Gagal: Periksa kembali inputan Anda.');
                }
            });
        });

        // 2. EDIT NASABAH (Fetch Data ke Modal)
        const editModal = new bootstrap.Modal(document.getElementById('editNasabahModal'));
        
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('editNasabahId').value = this.dataset.id;
                document.getElementById('editNomorInduk').value = this.dataset.nomorInduk;
                document.getElementById('editNamaNasabah').value = this.dataset.nama;
                document.getElementById('editAlamatNasabah').value = this.dataset.alamat;
                document.getElementById('editTeleponNasabah').value = this.dataset.telepon;
                document.getElementById('editSaldoAwal').value = this.dataset.saldo;
                document.getElementById('editNamaBank').value = this.dataset.bank;
                document.getElementById('editNomorRekening').value = this.dataset.norek;
                document.getElementById('editTotalSampah').value = this.dataset.sampah;

                document.getElementById('formEditNasabah').action = `/nasabah/update/${this.dataset.id}`;
                editModal.show();
            });
        });

        // 3. SUBMIT EDIT
        document.getElementById('formEditNasabah').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());

            fetch(this.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': formData.get('_token'),
                    'X-HTTP-Method-Override': 'PUT'
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(res => {
                if (res.success) {
                    alert(res.success);
                    window.location.reload();
                }
            });
        });

        // 4. HAPUS NASABAH (Disederhanakan)
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('nasabahNamaHapus').textContent = this.dataset.nama;
                document.getElementById('formHapusNasabah').action = `/nasabah/hapus/${this.dataset.id}`;
            });
        });

        document.getElementById('formHapusNasabah').addEventListener('submit', function(e) {
            e.preventDefault();
            fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': this.querySelector('[name="_token"]').value,
                    'X-HTTP-Method-Override': 'DELETE'
                }
            })
            .then(response => response.json())
            .then(res => {
                if (res.success) {
                    alert(res.success);
                    window.location.reload();
                }
            });
        });
    });
</script>
@endsection