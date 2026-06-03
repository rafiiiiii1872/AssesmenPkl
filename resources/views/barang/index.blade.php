@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Data Barang</h1>
        <a href="{{ auth()->user()->role === 'petugas' ? route('petugas.barang.create') : route('barang.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Barang
        </a>
    </div>

    <!-- Search dan Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('barang.index') }}" class="row g-3">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama atau kategori barang..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($kategori as $kat)
                            <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="form-check mt-2">
                        <input type="checkbox" name="stok_menipis" class="form-check-input" id="stokMenipis" value="1" {{ request('stok_menipis') ? 'checked' : '' }}>
                        <label class="form-check-label" for="stokMenipis">
                            Stok Menipis
                        </label>
                    </div>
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
        <a href="{{ route('barang.export-pdf') }}" class="btn btn-danger btn-sm">
            <i class="fas fa-file-pdf"></i> Export PDF
        </a>
        <a href="{{ route('barang.export-excel') }}" class="btn btn-success btn-sm">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
    </div>

    <!-- Tabel Barang -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 5%">No</th>
                        <th style="width: 20%">Nama Barang</th>
                        <th style="width: 15%">Kategori</th>
                        <th style="width: 10%">Stok</th>
                        <th style="width: 15%">Kondisi</th>
                        <th style="width: 10%">Foto</th>
                        <th style="width: 25%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $index => $barang)
                        <tr>
                            <td>{{ ($barangs->currentPage() - 1) * $barangs->perPage() + $loop->iteration }}</td>
                            <td>{{ $barang->nama_barang }}</td>
                            <td>{{ $barang->kategori_barang }}</td>
                            <td>
                                @if($barang->stok <= 5)
                                    <span class="badge bg-danger">{{ $barang->stok }}</span>
                                @elseif($barang->stok <= 10)
                                    <span class="badge bg-warning">{{ $barang->stok }}</span>
                                @else
                                    <span class="badge bg-success">{{ $barang->stok }}</span>
                                @endif
                            </td>
                            <td>{{ $barang->kondisi_barang }}</td>
                            <td>
                                @if($barang->foto_barang)
                                    <img src="{{ asset($barang->foto_barang) }}" alt="Foto" style="height: 40px; width: 40px; object-fit: cover; border-radius: 3px;">
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ auth()->user()->role === 'petugas' ? route('petugas.barang.edit', $barang->id) : route('barang.edit', $barang->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ auth()->user()->role === 'petugas' ? route('petugas.barang.destroy', $barang->id) : route('barang.destroy', $barang->id) }}" method="POST" style="display: inline;">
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
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-inbox" style="font-size: 2rem; color: #ccc;"></i>
                                <p class="text-muted">Tidak ada data barang</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $barangs->links() }}
    </div>
</div>
@endsection
