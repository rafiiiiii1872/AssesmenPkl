@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid px-4 py-3">

    <h5 class="text-muted mb-4" style="font-weight: 400; letter-spacing: 0.02em;">Dashboard</h5>

    {{-- Statistik Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Total Barang</div>
                <div class="stat-value">{{ $totalBarang }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Total Peminjaman</div>
                <div class="stat-value">{{ $totalPeminjaman }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Peminjaman Aktif</div>
                <div class="stat-value">{{ $peminjamanAktif }}</div>
            </div>
        </div>
    </div>

    {{-- Tables --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="simple-card">
                <div class="simple-card-header">Total Stok Barang</div>
                <div class="table-responsive">
                    <table class="simple-table">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Barang</th>
                                <th>Kategori</th>
                                <th class="text-center">Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(\App\Models\Barang::all() as $barang)
                                <tr>
                                    <td>
                                        @if($barang->foto_barang)
                                            <img src="{{ asset($barang->foto_barang) }}" alt="Foto" style="height: 40px; width: 40px; object-fit: cover; border-radius: 3px;">
                                        @else
                                            <span class="text-muted" style="font-size: 0.8rem;">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $barang->nama_barang }}</td>
                                    <td class="text-muted">{{ $barang->kategori_barang }}</td>
                                    <td class="text-center">
                                        @if($barang->stok <= 5)
                                            <span class="stok-badge danger">{{ $barang->stok }}</span>
                                        @elseif($barang->stok <= 10)
                                            <span class="stok-badge warning">{{ $barang->stok }}</span>
                                        @else
                                            <span class="stok-badge success">{{ $barang->stok }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty-state">Tidak ada data barang</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="simple-card">
                <div class="simple-card-header">Peminjaman Dikembalikan</div>
                <div class="table-responsive">
                    <table class="simple-table">
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Barang</th>
                                <th class="text-center">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(\App\Models\Peminjaman::where('status_peminjaman', 'dikembalikan')->with(['peminjam', 'barang'])->get() as $peminjaman)
                                <tr>
                                    <td>{{ $peminjaman->peminjam->nama_peminjam }}</td>
                                    <td class="text-muted">{{ $peminjaman->barang->nama_barang }}</td>
                                    <td class="text-center">{{ $peminjaman->jumlah_pinjam }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="empty-state">Tidak ada peminjaman yang dikembalikan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


</div>

<style>
    /* Stat Cards */
    .stat-card {
        border: none;
        border-radius: 6px;
        padding: 20px 24px;
    }
    .col-md-4:nth-child(1) .stat-card { background: #3b5bdb; }
    .col-md-4:nth-child(2) .stat-card { background: #0f9b6e; }
    .col-md-4:nth-child(3) .stat-card { background: #d97706; }
    .stat-label {
        font-size: 0.78rem;
        color: rgba(255,255,255,0.8);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .stat-value {
        font-size: 2rem;
        font-weight: 600;
        color: #fff;
        line-height: 1;
    }

    /* Simple Card */
    .simple-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 6px;
        overflow: hidden;
    }
    .simple-card-header {
        padding: 12px 16px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #212529;
        border-bottom: 1px solid #e9ecef;
        background: #f8f9fa;
    }

    /* Table */
    .simple-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
    }
    .simple-table thead tr {
        background: #f8f9fa;
    }
    .simple-table th {
        padding: 9px 16px;
        font-size: 0.75rem;
        font-weight: 600;
        color: #212529;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 1px solid #e9ecef;
    }
    .simple-table td {
        padding: 10px 16px;
        border-bottom: 1px solid #f1f3f4;
        color: #212529;
    }
    .simple-table tbody tr:last-child td {
        border-bottom: none;
    }
    .simple-table tbody tr:hover {
        background: #fafafa;
    }
    .text-muted {
        color: #212529 !important;
    }
    .text-center {
        text-align: center;
    }
    .empty-state {
        text-align: center;
        color: #adb5bd;
        padding: 24px !important;
        font-size: 0.85rem;
    }

    /* Stok Badges */
    .stok-badge {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 600;
    }
    .stok-badge.success { background: #d1fae5; color: #065f46; }
    .stok-badge.warning { background: #fef3c7; color: #92400e; }
    .stok-badge.danger  { background: #fee2e2; color: #991b1b; }
</style>
@endsection


