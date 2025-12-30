@extends('layouts.app')

@section('title', 'Transaksi - Bank Sampah SWSC')

@section('content')

<div class="transaksi-wrapper">

    {{-- ISI TRANSAKSI KAMU DI SINI --}}
    <h1 class="mb-2 text-dark fw-bold" style="margin-top: 0 !important;">Transaksi</h1>

    {{-- Notifikasi Error/Sukses (Wajib ada untuk melihat pesan dari Controller) --}}
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4 position-relative"> 
        <a href="{{ route('transaksi') }}" class="btn fw-bold" style="background-color: #4b598d; border-color: #4b598d; color: white;">
            <i class="fas fa-plus me-1"></i> Buat Transaksi Baru
        </a>

        <div class="position-relative" style="width: 260px;">
            <input 
                type="text" 
                id="search_no_induk"
                class="form-control"
                placeholder="Cari No. Induk Nasabah..."
                autocomplete="off"
            >

            <div id="hasil_no_induk" class="list-group position-absolute w-100" style="z-index: 1000;"></div>
        </div>
    </div>

    
    {{-- FORM INPUT UTAMA (Semua input harus berada di form ini) --}}
    {{-- Action diarahkan ke simpan_sementara untuk alur multi-step --}}
    <form action="{{ route('transaksi.simpan_awal') }}" method="POST" class="mx-auto" style="max-width: 600px;">
        @csrf

        {{-- Nama Nasabah --}}
        <div class="mb-4">
            <label for="nama_nasabah" class="form-label fw-bold">Nama Nasabah</label>
            <input 
                type="text" 
                id="nama_nasabah" 
                name="nama" 
                placeholder="Nama Nasabah" 
                class="form-control form-control-lg" 
                style="background-color: #e9ecef; border: none; height: 50px;" 
                value="{{ old('nama') }}"
                required>
            @error('nama') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>
        
        {{-- No Telp --}}
        <div class="mb-4">
            <label for="no_telp" class="form-label fw-bold">No Telp</label>
            <input 
                type="text" 
                id="no_telp" 
                name="telp" 
                placeholder="+62" 
                class="form-control form-control-lg" 
                style="background-color: #e9ecef; border: none; height: 50px;"
                value="{{ old('telp') }}">
            @error('telp') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>
        
        {{-- Alamat --}}
        <div class="mb-4">
            <label for="alamat" class="form-label fw-bold">Alamat</label>
            <input 
                type="text" 
                id="alamat" 
                name="alamat" 
                placeholder="Alamat Lengkap" 
                class="form-control form-control-lg" 
                style="background-color: #e9ecef; border: none; height: 50px;"
                value="{{ old('alamat') }}">
            @error('alamat') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        {{-- JENIS SAMPAH (SELECT) --}}
        <div class="mb-4">
            <label for="jenis_sampah" class="form-label fw-bold">Jenis Sampah</label>
            <select id="jenis_sampah" name="jenis_sampah_id" class="form-select form-select-lg" style="background-color: #e9ecef; border: none; height: 50px;" required>
                <option value="" data-harga="0">Pilih Jenis Sampah</option>
                @foreach ($data_sampah as $sampah)
                    {{-- PERBAIKAN: Menampilkan Kategori dan Nama Barang --}}
                    <option value="{{ $sampah->id }}" data-harga="{{ $sampah->harga_per_kg }}" {{ old('jenis_sampah_id') == $sampah->id ? 'selected' : '' }}>
                        {{ $sampah->kategori }} - {{ $sampah->nama_barang }} (Rp {{ number_format($sampah->harga_per_kg) }}/Kg)
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Berat --}}
        <div class="mb-4">
            <label for="berat" class="form-label fw-bold">Berat (Kg)</label>
            <input 
                type="number" 
                id="berat" 
                name="berat" 
                placeholder="Kg:" 
                class="form-control form-control-lg" 
                style="background-color: #e9ecef; border: none; height: 50px;" 
                step="0.01" 
                min="0"
                value="{{ old('berat') }}"
                required>
            @error('berat') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        {{-- CONTAINER TOTAL HARGA --}}
        <div class="mb-5 p-3 rounded d-flex justify-content-between align-items-center"
            style="background-color:#f0f0f0;border:1px solid #ccc;">
            <span class="fs-5 fw-bold">Total Harga:</span>
            <span id="total_harga" class="fs-4 fw-bold text-primary">Rp 0</span>
            <input type="hidden" name="total_nominal" id="total_nominal_input" value="0">
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-lg fw-bold"
                    style="background:#4b598d;color:white;">
                Simpan Transaksi
            </button>
        </div>
    </form>
</div>

{{-- SCRIPT JAVASCRIPT UNTUK KALKULASI REAL-TIME --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectJenisSampah = document.getElementById('jenis_sampah');
        const inputBerat = document.getElementById('berat');
        const displayTotalHarga = document.getElementById('total_harga');
        const inputTotalNominal = document.getElementById('total_nominal_input');

        function hitungTotalHarga() {
            const selectedOption = selectJenisSampah.options[selectJenisSampah.selectedIndex];
            const hargaPerKg = parseFloat(selectedOption.getAttribute('data-harga')) || 0;
            const berat = parseFloat(inputBerat.value) || 0;
            
            let total = hargaPerKg * berat;
            
            // Bulatkan total nominal ke integer terdekat
            total = Math.round(total);

            // Format dan tampilkan
            displayTotalHarga.textContent = 'Rp ' + total.toLocaleString('id-ID');
            
            // Simpan nilai numerik (tanpa format) ke input tersembunyi
            inputTotalNominal.value = total;
        }

        selectJenisSampah.addEventListener('change', hitungTotalHarga);
        inputBerat.addEventListener('input', hitungTotalHarga);

        // Hitung total saat halaman dimuat
        hitungTotalHarga();
    });
</script>

<script>
document.getElementById('search_no_induk').addEventListener('keyup', function () {
    let q = this.value;

    if (q.length < 2) {
        document.getElementById('hasil_no_induk').innerHTML = '';
        return;
    }

    fetch(`{{ route('nasabah.cari_no_induk') }}?q=${q}`)
        .then(res => res.json())
        .then(data => {
            let html = '';
            data.forEach(n => {
                html += `
                    <a href="#" class="list-group-item list-group-item-action"
                        data-nama="${n.nama_lengkap}"
                        data-telp="${n.nomor_telepon}"
                        data-alamat="${n.alamat}">
                        ${n.no_induk} - ${n.nama_lengkap}
                    </a>
                `;
            });
            document.getElementById('hasil_no_induk').innerHTML = html;
        });
});

document.getElementById('hasil_no_induk').addEventListener('click', function (e) {
    e.preventDefault();

    if (e.target.tagName === 'A') {
        document.getElementById('nama_nasabah').value = e.target.dataset.nama;
        document.getElementById('no_telp').value = e.target.dataset.telp;
        document.getElementById('alamat').value = e.target.dataset.alamat;

        document.getElementById('hasil_no_induk').innerHTML = '';
        document.getElementById('search_no_induk').value = '';
    }
});
</script>

@endsection