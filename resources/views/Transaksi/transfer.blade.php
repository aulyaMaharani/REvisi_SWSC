@extends('halaman_utama.index') {{-- Sesuaikan dengan nama layout Anda --}}

@section('title', 'Konfirmasi Pembayaran Transfer')

@section('content')
<div class="main-content mx-auto" style="max-width: 700px;">
    <h2 class="text-dark fw-bold mb-4 text-center">Konfirmasi Pembayaran Transfer</h2>

    <div class="card p-5 shadow-sm">
        <h4 class="mb-3">Ringkasan Transaksi</h4>
        
        <table class="table table-borderless">
            <tr>
                <td class="fw-bold">Nama Nasabah:</td>
                <td>{{ $nasabah->nama_lengkap }}</td> 
            </tr>
            <tr>
                <td class="fw-bold">No. Telp:</td>
                <td>{{ $transaksiData['telp'] }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Berat Total:</td>
                <td>{{ number_format($transaksiData['berat'], 2) }} Kg</td>
            </tr>
            <tr>
                <td class="fw-bold fs-4">TOTAL TRANSFER:</td>
                <td class="fs-4 fw-bold text-success">Rp {{ number_format($transaksiData['total_nominal']) }}</td>
            </tr>
        </table>

        <div class="alert alert-warning mt-4" role="alert">
            <h5 class="alert-heading">Rekening Tujuan Transfer (Nasabah)</h5>
            Pastikan Anda telah melakukan transfer dana sebesar **Rp {{ number_format($transaksiData['total_nominal']) }}** ke rekening di bawah ini:
            <hr>
            <p class="mb-1">Bank: <strong class="text-dark">{{ $nasabah->nama_bank ?? 'N/A' }}</strong></p>
            <p class="mb-1">Nomor Rekening: <strong class="text-dark">{{ $nasabah->nomor_rekening ?? 'N/A' }}</strong></p>
            <p class="mb-0">Atas Nama: <strong class="text-dark">{{ $nasabah->nama_lengkap }}</strong></p>
        </div>
        
        <form action="{{ route('transaksi.store') }}" method="POST" class="mt-4 text-center">
            @csrf
            {{-- Tambahkan dua baris ini --}}
            <input type="hidden" name="payment_method" value="pembayaran_transfer">
            <input type="hidden" name="transaksi_id" value="{{ $transaksiData['transaksi_id'] }}">
            
            <button type="submit" class="btn btn-success btn-lg fw-bold">
                Konfirmasi Transfer Selesai & Catat
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="{{ route('laporan.penimbangan') }}" class="btn btn-outline-secondary">
                ← Kembali ke Laporan Penimbangan
            </a>
        </div>
    </div>
</div>
@endsection