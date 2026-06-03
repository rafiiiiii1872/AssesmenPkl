@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Data Peminjaman Barang</h1>
        <a href="{{ auth()->user()->role === 'petugas' ? route('petugas.peminjaman.create') : route('peminjaman.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Peminjaman
        </a>
    </div>

    <!-- Search dan Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('peminjaman.index') }}" class="row g-3">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama peminjam atau barang..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Export Buttons -->
    <div class="mb-3">
        <a href="{{ route('peminjaman.export-pdf') }}" class="btn btn-danger btn-sm">
            <i class="fas fa-file-pdf"></i> Export PDF
        </a>
        <a href="{{ route('peminjaman.export-excel') }}" class="btn btn-success btn-sm">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
    </div>

    <!-- Tabel Peminjaman -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 5%">No</th>
                        <th style="width: 15%">Nama Peminjam</th>
                        <th style="width: 15%">Barang</th>
                        <th style="width: 8%">Jumlah</th>
                        <th style="width: 12%">Tgl Pinjam</th>
                        <th style="width: 12%">Tgl Kembali</th>
                        <th style="width: 12%">Status</th>
                        <th style="width: 21%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $index => $peminjaman)
                        <tr>
                            <td>{{ ($peminjamans->currentPage() - 1) * $peminjamans->perPage() + $loop->iteration }}</td>
                            <td>{{ $peminjaman->peminjam->nama_peminjam }}</td>
                            <td>{{ $peminjaman->barang->nama_barang }}</td>
                            <td>{{ $peminjaman->jumlah_pinjam }}</td>
                            <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d/m/Y') }}</td>
                            <td>{{ $peminjaman->tanggal_kembali ? \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d/m/Y') : '-' }}</td>
                            <td>
                                @if($peminjaman->status_peminjaman == 'dipinjam')
                                    <span class="badge bg-warning">Dipinjam</span>
                                @elseif($peminjaman->status_peminjaman == 'dikembalikan')
                                    <span class="badge bg-success">Dikembalikan</span>
                                @elseif($peminjaman->status_peminjaman == 'terlambat')
                                    <span class="badge bg-danger">Terlambat</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ auth()->user()->role === 'petugas' ? route('petugas.peminjaman.edit', $peminjaman->id) : route('peminjaman.edit', $peminjaman->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ auth()->user()->role === 'petugas' ? route('petugas.peminjaman.destroy', $peminjaman->id) : route('peminjaman.destroy', $peminjaman->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-inbox" style="font-size: 2rem; color: #ccc;"></i>
                                <p class="text-muted">Tidak ada data peminjaman</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $peminjamans->links() }}
    </div>
</div>
@endsection
