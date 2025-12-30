@extends('halaman_utama.index') 

@section('title', 'Laporan Data Penimbangan - Bank Sampah SWSC')

@section('content')
<div class="container-fluid">
    <h1 class="text-dark fw-bold mb-5">Laporan Data Penimbangan</h1>

    <div class="card shadow-sm p-4" style="border-radius: 10px; background: white;">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>No Telp</th>
                        <th>Tanggal</th>
                        <th>Jenis Sampah</th>
                        <th>Berat Sampah</th>
                        <th>Pendapatan (Rp)</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($riwayat_penimbangan as $index => $data)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $data->nama_nasabah }}</td>
                        <td>{{ $data->nomor_telepon }}</td>
                        <td>{{ \Carbon\Carbon::parse($data->tanggal_transaksi)->format('d/m/Y') }}</td>
                        <td>{{ $data->jenisSampah->kategori ?? 'Tidak Ada' }}</td>
                        <td>{{ number_format($data->berat_kg, 2) }} Kg</td>
                        <td>Rp {{ number_format(abs($data->nominal_tabungan)) }}</td>

                        {{-- PERBAIKAN LOGIKA STATUS --}}
                        <td>
                            @if ($data->status === 'pending')
                                <form action="{{ route('laporan.penimbangan.tabung', $data->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">Tabung</button>
                                </form>
                                <a href="{{ route('laporan.penimbangan.bayar', $data->id) }}" class="btn btn-sm btn-warning">Bayar</a>
                            @else
                                {{-- Jika Status Sudah Selesai, Tampilkan Tipe Transaksinya --}}
                                @if ($data->tipe_transaksi === 'tabung')
                                    <span class="badge bg-success"><i class="fas fa-piggy-bank"></i> Ditabung</span>
                                @elseif ($data->tipe_transaksi === 'pembayaran_tunai')
                                    <span class="badge bg-warning text-dark"><i class="fas fa-money-bill-wave"></i> Bayar Tunai</span>
                                @elseif ($data->tipe_transaksi === 'pembayaran_transfer')
                                    <span class="badge bg-info text-dark"><i class="fas fa-exchange-alt"></i> Transfer</span>
                                @else
                                    <span class="badge bg-secondary">Selesai</span>
                                @endif
                            @endif
                        </td>

                        {{-- AKSI --}}
                        <td>
                            <a href="{{ route('laporan.cetak_penimbangan', $data->id) }}"
                               class="btn btn-sm btn-primary"
                               target="_blank">
                                <i class="fas fa-print"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">
                            Belum ada data riwayat penimbangan yang tercatat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
