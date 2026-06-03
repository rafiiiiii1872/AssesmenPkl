<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Barang</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h1 { text-align: center; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #4e73df; color: white; padding: 10px; text-align: left; border: 1px solid #ddd; }
        td { padding: 8px; border: 1px solid #ddd; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .meta { margin-bottom: 20px; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <h1>Laporan Data Barang</h1>
    <div class="meta">
        <p>Tanggal: {{ date('d/m/Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Nama Barang</th>
                <th width="20%">Kategori</th>
                <th width="10%">Stok</th>
                <th width="15%">Kondisi</th>
                <th width="25%">Tanggal Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barangs as $index => $barang)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>{{ $barang->kategori_barang }}</td>
                    <td>{{ $barang->stok }}</td>
                    <td>{{ $barang->kondisi_barang }}</td>
                    <td>{{ $barang->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="meta" style="margin-top: 30px;">
        <p><strong>Total Barang:</strong> {{ count($barangs) }}</p>
        <p><strong>Total Stok:</strong> {{ $barangs->sum('stok') }}</p>
    </div>
</body>
</html>
