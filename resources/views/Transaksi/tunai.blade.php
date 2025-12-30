@extends('halaman_utama.index') 

@section('title', 'Konfirmasi Pembayaran Tunai')

@section('content')
<div class="container">
    <h1 class="text-dark fw-bold mb-5">Transaksi</h1>
    
    <div class="card p-5 text-center shadow-sm" style="border-radius: 15px;">
        <h2 class="mb-4">Konfirmasi Pembayaran Tunai</h2>
        
        <p class="h4 text-success mb-5">
            Silakan lakukan pembayaran secara tunai sebesar <br>
            <strong class="display-6">Rp {{ number_format($transaksiData['total_nominal'] ?? 0) }}</strong>
        </p>
        
        <form action="{{ route('transaksi.store') }}" method="POST">
            @csrf
            {{-- Tambahkan dua baris ini --}}
            <input type="hidden" name="payment_method" value="pembayaran_tunai">
            <input type="hidden" name="transaksi_id" value="{{ $transaksiData['transaksi_id'] }}">

            <button type="submit" class="btn btn-primary btn-lg mt-3">
                Simpan & Selesaikan Transaksi
            </button>
        </form>
        
        <div class="mt-4">
            <a href="{{ route('laporan.penimbangan') }}" class="text-muted text-decoration-none">
                <i class="fas fa-arrow-left"></i> Batal dan Kembali
            </a>
        </div>
    </div>
</div>
@endsection