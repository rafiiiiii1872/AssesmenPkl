@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('extra-css')
<style>
    /* ── Base ── */
    .dash-wrap {
        padding: 24px;
        font-family: 'Segoe UI', sans-serif;
    }

    /* ── Page Title ── */
    .page-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 4px;
    }
    .page-sub {
        font-size: 0.85rem;
        color: #555;
        margin-bottom: 24px;
    }

    /* ── Stat Cards ── */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 992px) { .stat-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 576px) { .stat-grid { grid-template-columns: 1fr; } }

    .stat-card {
        border-radius: 8px;
        padding: 20px;
        color: #fff;
    }
    .stat-card.blue   { background: #2563eb; }
    .stat-card.amber  { background: #d97706; }
    .stat-card.green  { background: #059669; }
    .stat-card.red    { background: #dc2626; }

    .stat-label {
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: rgba(255,255,255,0.8);
        margin-bottom: 8px;
    }
    .stat-value {
        font-size: 2.2rem;
        font-weight: 700;
        color: #fff;
        line-height: 1;
    }

    /* ── Action Buttons ── */
    .action-bar {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }
    .action-bar .btn {
        font-size: 0.85rem;
        font-weight: 600;
        padding: 8px 18px;
        border-radius: 6px;
    }

    /* ── Cards ── */
    .card-box {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 20px;
    }
    .card-box-header {
        padding: 13px 18px;
        font-size: 0.88rem;
        font-weight: 700;
        color: #1a1a2e;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .card-box-header a {
        font-size: 0.78rem;
        font-weight: 600;
    }

    /* ── Tables ── */
    .data-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
    }
    .data-table thead th {
        padding: 10px 16px;
        background: #f3f4f6;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #374151;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
    }
    .data-table tbody td {
        padding: 11px 16px;
        color: #111827;
        border-bottom: 1px solid #f3f4f6;
        font-size: 0.875rem;
    }
    .data-table tbody tr:last-child td { border-bottom: none; }
    .data-table tbody tr:hover { background: #f9fafb; }
    .data-table .sub-text { color: #6b7280; font-size: 0.8rem; }
    .data-table .text-center { text-align: center; }

    /* ── Badges ── */
    .stok-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 700;
    }
    .stok-badge.danger  { background: #fee2e2; color: #991b1b; }
    .stok-badge.warning { background: #fef3c7; color: #92400e; }
    .stok-badge.success { background: #d1fae5; color: #065f46; }

    .status-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 4px;
        font-size: 0.78rem;
        font-weight: 700;
    }
    .status-badge.dipinjam    { background: #fef3c7; color: #92400e; }
    .status-badge.dikembalikan{ background: #d1fae5; color: #065f46; }
    .status-badge.terlambat   { background: #fee2e2; color: #991b1b; }

    /* ── Empty ── */
    .empty-row td {
        text-align: center;
        padding: 32px !important;
        color: #9ca3af;
        font-size: 0.85rem;
        font-style: italic;
    }

    /* ── Pagination ── */
    .pagination-wrap {
        padding: 12px 18px;
        border-top: 1px solid #e5e7eb;
    }

    /* ── Btn xs ── */
    .btn-xs {
        padding: 3px 8px;
        font-size: 0.78rem;
        border-radius: 4px;
    }
</style>
@endsection

@section('content')
<div class="dash-wrap">

    {{-- Page Title --}}
    <div class="page-title">Dashboard Petugas</div>
    <div class="page-sub">Kelola peminjaman dan barang dengan mudah</div>

    {{-- Stat Cards --}}
    <div class="stat-grid">
        <div class="stat-card blue">
            <div class="stat-label">Total Barang</div>
            <div class="stat-value">{{ $totalBarang }}</div>
        </div>
        <div class="stat-card amber">
            <div class="stat-label">Total Peminjaman</div>
            <div class="stat-value">{{ $totalPeminjaman }}</div>
        </div>
        <div class="stat-card green">
            <div class="stat-label">Peminjaman Aktif</div>
            <div class="stat-value">{{ $peminjamanAktif }}</div>
        </div>
        <div class="stat-card red">
            <div class="stat-label">Total Peminjam</div>
            <div class="stat-value">{{ $totalPeminjam }}</div>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="action-bar">
        <a href="{{ route('petugas.peminjaman.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle"></i> Tambah Peminjaman
        </a>
        <a href="{{ route('petugas.barang.index') }}" class="btn btn-secondary">
            <i class="fas fa-box"></i> Kelola Barang
        </a>
        <a href="{{ route('petugas.peminjaman.index') }}" class="btn btn-info text-white">
            <i class="fas fa-list-check"></i> Lihat Semua Peminjaman
        </a>
    </div>

    {{-- Tables Row --}}
    <div class="row g-3 mb-3">
        {{-- Stok Barang --}}
        <div class="col-md-6">
            <div class="card-box">
                <div class="card-box-header">Total Stok Barang</div>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Barang</th>
                                <th>Kategori</th>
                                <th class="text-center">Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($barangs as $barang)
                                <tr>
                                    <td>
                                        @if($barang->foto_barang)
                                            <img src="{{ asset($barang->foto_barang) }}" alt="Foto" style="height: 40px; width: 40px; object-fit: cover; border-radius: 3px;">
                                        @else
                                            <span style="font-size: 0.8rem; color: #6b7280;">-</span>
                                        @endif
                                    </td>
                                    <td><strong>{{ $barang->nama_barang }}</strong></td>
                                    <td>{{ $barang->kategori_barang }}</td>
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
                                <tr class="empty-row"><td colspan="4">Tidak ada data barang</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Daftar Peminjam --}}
        <div class="col-md-6">
            <div class="card-box">
                <div class="card-box-header">Daftar Peminjam</div>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Nama Peminjam</th>
                                <th>Kelas</th>
                                <th>Jurusan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjams as $peminjam)
                                <tr>
                                    <td><strong>{{ $peminjam->nama_peminjam }}</strong></td>
                                    <td>{{ $peminjam->kelas }}</td>
                                    <td>{{ $peminjam->jurusan }}</td>
                                </tr>
                            @empty
                                <tr class="empty-row"><td colspan="3">Tidak ada data peminjam</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Peminjaman Terbaru --}}
    <div class="card-box">
        <div class="card-box-header">
            <span>Daftar Peminjaman Terbaru</span>
            <a href="{{ route('petugas.peminjaman.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Peminjam</th>
                        <th>Barang</th>
                        <th class="text-center">Jumlah</th>
                        <th>Tanggal Pinjam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamanList as $index => $peminjaman)
                        <tr>
                            <td>{{ $peminjamanList->firstItem() + $index }}</td>
                            <td><strong>{{ $peminjaman->peminjam->nama_peminjam ?? '-' }}</strong></td>
                            <td>{{ $peminjaman->barang->nama_barang ?? '-' }}</td>
                            <td class="text-center">{{ $peminjaman->jumlah_pinjam }}</td>
                            <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y') }}</td>
                            <td>
                                @if($peminjaman->status_peminjaman === 'dipinjam')
                                    <span class="status-badge dipinjam">Dipinjam</span>
                                @elseif($peminjaman->status_peminjaman === 'dikembalikan')
                                    <span class="status-badge dikembalikan">Dikembalikan</span>
                                @else
                                    <span class="status-badge terlambat">Terlambat</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('petugas.peminjaman.edit', $peminjaman->id) }}" class="btn btn-xs btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('petugas.peminjaman.destroy', $peminjaman->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger" onclick="return confirm('Hapus peminjaman ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="7">Tidak ada data peminjaman</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($peminjamanList->hasPages())
            <div class="pagination-wrap">
                {{ $peminjamanList->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
