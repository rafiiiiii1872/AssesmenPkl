@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h1 class="h3 mb-0">📦 Daftar Barang Tersedia</h1>
            <p class="text-muted">Pilih barang yang ingin Anda pinjam</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('user.dashboard') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('barang.user') }}" method="GET" class="row g-3">
                <div class="col-md-6">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama barang..."
                        value="{{ request('search') }}"
                    >
                </div>
                <div class="col-md-4">
                    <select name="kategori" class="form-select">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $kat)
                            <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>
                                {{ $kat }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Cari</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Barang -->
    @if($barangs->count() > 0)
        <div class="row">
            @foreach($barangs as $barang)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm hover-card">
                        @if($barang->foto_barang)
                            <img src="{{ asset($barang->foto_barang) }}" class="card-img-top" alt="{{ $barang->nama_barang }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-image text-muted" style="font-size: 3rem;"></i>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title mb-2">{{ $barang->nama_barang }}</h5>

                            <p class="card-text text-muted mb-3">
                                <small>
                                    <span class="badge bg-info">{{ $barang->kategori_barang }}</span>
                                    <span class="badge bg-secondary">{{ $barang->kondisi_barang }}</span>
                                </small>
                            </p>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <small class="text-muted">Stok Tersedia</small>
                                    <strong>{{ $barang->stok }} unit</strong>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar" style="width: {{ min($barang->stok * 10, 100) }}%"></div>
                                </div>
                            </div>

                            <a href="{{ route('peminjaman.user.create') }}?barang_id={{ $barang->id }}" class="btn btn-primary btn-sm mt-auto">
                                Pinjam Barang
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $barangs->links() }}
        </div>
    @else
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Tidak ada barang yang tersedia atau sesuai dengan pencarian Anda.
        </div>
    @endif
</div>

<style>
    .hover-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
    }
</style>
@endsection
