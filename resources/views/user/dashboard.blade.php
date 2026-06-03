@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">Selamat datang, {{ auth()->user()->name }}! 👋</h1>
            <p class="text-muted">Kelola peminjaman barang Anda dengan mudah</p>
        </div>
        <div class="col-md-4 text-end">
            <form action="{{ route('auth.logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-danger">Logout</button>
            </form>
        </div>
    </div>

    <!-- Navigation Cards -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">📦 Lihat Barang Tersedia</h5>
                    <p class="card-text text-muted">Lihat daftar barang yang dapat dipinjam</p>
                    <a href="{{ route('barang.user') }}" class="btn btn-primary">Lihat Barang</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">➕ Buat Peminjaman Baru</h5>
                    <p class="card-text text-muted">Pinjam barang yang Anda butuhkan</p>
                    <a href="{{ route('peminjaman.user.create') }}" class="btn btn-success">Buat Peminjaman</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Peminjaman -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0">📋 Riwayat Peminjaman Saya</h5>
        </div>
        <div class="card-body">
            @if($peminjamanUser->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Barang</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjamanUser as $index => $peminjaman)
                                <tr>
                                    <td>{{ $peminjamanUser->firstItem() + $index }}</td>
                                    <td>{{ $peminjaman->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y') }}</td>
                                    <td>{{ $peminjaman->tanggal_kembali ? \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d-m-Y') : '-' }}</td>
                                    <td>{{ $peminjaman->jumlah_pinjam }}</td>
                                    <td>
                                        @if($peminjaman->status_peminjaman === 'dipinjam')
                                            <span class="badge bg-warning text-dark">Dipinjam</span>
                                        @elseif($peminjaman->status_peminjaman === 'dikembalikan')
                                            <span class="badge bg-success">Dikembalikan</span>
                                        @else
                                            <span class="badge bg-danger">Terlambat</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Anda belum melakukan peminjaman
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $peminjamanUser->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
    }

    .table-hover tbody tr:hover {
        background-color: #f5f5f5;
    }
</style>
@endsection
