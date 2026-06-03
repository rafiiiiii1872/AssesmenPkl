<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Peminjaman</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h1 { text-align: center; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #4e73df; color: white; padding: 10px; text-align: left; border: 1px solid #ddd; }
        td { padding: 8px; border: 1px solid #ddd; font-size: 11px; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .meta { margin-bottom: 20px; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <h1>Laporan Data Peminjaman Barang</h1>
    <div class="meta">
        <p>Tanggal: {{ date('d/m/Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="15%">Peminjam</th>
                <th width="15%">Barang</th>
                <th width="8%">Jumlah</th>
                <th width="12%">Tgl Pinjam</th>
                <th width="12%">Tgl Kembali</th>
                <th width="12%">Status</th>
                <th width="23%">Tanggal Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjamans as $index => $peminjaman)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $peminjaman->peminjam->nama_peminjam }}</td>
                    <td>{{ $peminjaman->barang->nama_barang }}</td>
                    <td>{{ $peminjaman->jumlah_pinjam }}</td>
                    <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d/m/Y') }}</td>
                    <td>{{ $peminjaman->tanggal_kembali ? \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d/m/Y') : '-' }}</td>
                    <td>{{ ucfirst($peminjaman->status_peminjaman) }}</td>
                    <td>{{ $peminjaman->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="meta" style="margin-top: 30px;">
        <p><strong>Total Peminjaman:</strong> {{ count($peminjamans) }}</p>
        <p><strong>Status Dipinjam:</strong> {{ $peminjamans->where('status_peminjaman', 'dipinjam')->count() }}</p>
        <p><strong>Status Dikembalikan:</strong> {{ $peminjamans->where('status_peminjaman', 'dikembalikan')->count() }}</p>
        <p><strong>Status Terlambat:</strong> {{ $peminjamans->where('status_peminjaman', 'terlambat')->count() }}</p>
    </div>
</body>
</html>
