<!DOCTYPE html>
<html>
<head>
    <title>Bukti Transaksi Bank Sampah</title>
    <style>
        body { font-family: sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .details { margin-top: 30px; border: 1px solid #ccc; padding: 15px; }
        .details table { width: 100%; border-collapse: collapse; }
        .details table td { padding: 8px; border-bottom: 1px solid #eee; }
        .details table td:first-child { font-weight: bold; width: 35%; }
    </style>
</head>
<body>
    <div class="header">
        <h2>BANK SAMPAH SWSC</h2>
        <p>Bukti Transaksi Penimbangan Sampah</p>
        <hr>
    </div>

    <h3>Data Nasabah</h3>
    <div class="details">
        <table>
            <tr><td>Nama Nasabah</td><td>: {{ $transaksi->nama_nasabah }}</td></tr>
            <tr><td>No. Telepon</td><td>: {{ $transaksi->nomor_telepon }}</td></tr>
            <tr><td>Alamat</td><td>: {{ $transaksi->alamat_nasabah }}</td></tr>
        </table>
    </div>

    <h3>Detail Penimbangan</h3>
    <div class="details">
        <table>
            <tr><td>ID Transaksi</td><td>: {{ $transaksi->id }}</td></tr>
            <tr><td>Tanggal Transaksi</td><td>: {{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('d F Y H:i') }}</td></tr>
            <tr><td>Jenis Sampah</td><td>: {{ $transaksi->jenisSampah->nama_jenis }}</td></tr>
            <tr><td>Harga Satuan/Kg</td><td>: Rp {{ number_format($transaksi->jenisSampah->harga_per_kg) }}</td></tr>
            <tr><td>Berat Sampah</td><td>: {{ number_format($transaksi->berat_kg, 2) }} Kg</td></tr>
            <tr style="background-color: #f0f0f0;">
                <td>Total Pendapatan</td>
                <td>: **Rp {{ number_format($transaksi->nominal_tabungan) }}**</td>
            </tr>
        </table>
    </div>
    <p style="margin-top: 50px;">Hormat kami,<br>Pengelola Bank Sampah</p>
</body>
</html>