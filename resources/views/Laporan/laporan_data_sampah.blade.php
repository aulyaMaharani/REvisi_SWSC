@extends('layouts.app') 

@section('title', 'Laporan Data Sampah - Bank Sampah SWSC')

@section('content')

{{-- DIV main-content DIBUANG AGAR TIDAK DOUBLE MARGIN/KE KANAN BANGET --}}
<h1 class="text-dark fw-bold mb-5">Laporan Data Sampah</h1>

<div class="card-data">
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Jenis Sampah</th>
                    <th>Harga Satuan (Per Kg)</th> 
                    <th>Total Berat Sampah (Kg)</th>
                    <th>Total Pendapatan (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($laporan_sampah as $index => $data)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $data->barang }}</td> {{-- Perbaikan: variabel sesuai query controller --}}
                        <td>Rp {{ number_format($data->harga_per_kg) }}</td>
                        <td>{{ number_format($data->total_berat, 2) }} Kg</td> 
                        <td>Rp {{ number_format(abs($data->total_pendapatan)) }}</td>
                    </tr>
                @endforeach
                
                @if ($laporan_sampah->isEmpty())
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada data transaksi sampah.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

@endsection