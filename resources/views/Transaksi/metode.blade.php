@extends('layouts.app')

@section('title', 'Metode Pembayaran - Bank Sampah SWSC')

@section('content')

{{-- Struktur Sidebar (Dibiarkan sama, tidak diubah) --}}
<div class="sidebar-toggle" id="sidebarToggle">
    <i class="fas fa-bars"></i>
</div>
<div class="sidebar d-md-block" id="sidebar">
    <div class="text-center mb-4">
        <i class="fas fa-recycle fa-2x text-warning mb-3"></i>
        <h5 class="fw-bold text-white">BANK SAMPAH SWSC</h5>
        <hr class="mx-3 border-light">
    </div>
    
    {{-- Navigasi Sidebar --}}
    <a href="{{ route('index') }}"><i class="fas fa-chart-line me-2"></i> Dashboard</a>
    <a href="{{ route('nasabah') }}"><i class="fas fa-users me-2"></i> Data Nasabah</a>
    <a href="{{ route('sampah') }}"><i class="fas fa-trash-alt me-2"></i> Data Sampah</a>
    <a href="#"><i class="fas fa-file-alt me-2"></i> Laporan</a>
    <a href="{{ route('transaksi') }}" class="active">
         <i class="fas fa-exchange-alt me-2"></i> Transaksi
    </a>

    {{-- Log Out --}}
    <div style="position: absolute; bottom: 20px; width: 100%;">
        <a href="{{ route('logout') }}" class="text-white text-decoration-none p-3 d-block" style="background: #e57373;">
            <i class="fas fa-sign-out-alt me-2"></i> Log Out
        </a>
    </div>
</div>

{{-- Konten Utama --}}
    
    {{-- Judul Utama --}}
    <h1 class="mb-4 text-dark fw-bold" style="margin-top: 0 !important;">Transaksi</h1>

    {{-- Konten Pilih Metode Pembayaran --}}
    <div class="text-center mt-5">
        {{-- Judul Metode --}}
        <h2 class="fw-bold mb-5" style="font-size: 2rem;">Pilih Metode Pembayaran</h2>

        {{-- Container untuk tombol Tunai dan Transfer --}}
        <div class="d-flex justify-content-center gap-5">
            
            {{-- 1. Tombol Tunai: UBAH menjadi FORM POST --}}
            <form action="{{ route('transaksi.konfirmasi_tunai') }}" method="POST" style="width: 250px;">
                @csrf
                <button type="submit" class="card text-decoration-none w-100 h-100" 
                    style="background-color: #4b598d; color: white; border-radius: 10px; height: 180px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border: none;">
                    <span class="fs-3 fw-bold">Tunai</span>
                </button>
            </form>
            
            {{-- 2. Tombol Transfer: UBAH menjadi FORM POST --}}
            <form action="{{ route('transaksi.konfirmasi_transfer') }}" method="POST" style="width: 250px;">
                @csrf
                <button type="submit" class="card shadow-sm p-5 text-center rounded w-100 h-100" 
                    style="background-color: #4b598d; color: white; border-radius: 10px; height: 180px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border: none;">
                    <h3 class="fw-bold m-0">Transfer</h3>
                </button>
            </form>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection