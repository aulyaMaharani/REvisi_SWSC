@extends('layouts.app') 

@section('title', 'Laporan - Bank Sampah SWSC')

@section('content')

{{-- Struktur Sidebar (Omitted for brevity, assumed to be correct) --}}
{{-- ... --}}

<div class="main-content">
    <h1 class="text-dark fw-bold mb-5">Laporan</h1>

    <div class="text-center mb-5">
        <h2 class="mb-5">Pilih Jenis Laporan</h2>
    </div>

    {{-- CONTAINER PILIHAN LAPORAN --}}
    <div class="d-flex justify-content-center gap-5 mt-5">
        
        {{-- KOTAK 1: LAPORAN DATA SAMPAH --}}
        <a href="{{ route('laporan.sampah') }}" class="text-decoration-none">
            <div class="card shadow-sm p-4 text-center rounded" 
                 style="width: 250px; height: 180px; background-color: #4b598d; color: white; display: flex; align-items: center; justify-content: center;">
                <h3 class="fw-bold m-0">Laporan Data Sampah</h3>
            </div>
        </a>
        
        {{-- KOTAK 2: LAPORAN DATA PENIMBANGAN --}}
        <a href="{{ route('laporan.penimbangan') }}" class="text-decoration-none">
            <div class="card shadow-sm p-4 text-center rounded" 
                 style="width: 250px; height: 180px; background-color: #4b598d; color: white; display: flex; align-items: center; justify-content: center;">
                <h3 class="fw-bold m-0">Laporan Data Penimbangan</h3>
            </div>
        </a>

    </div>
</div>

@endsection