@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">➕ Buat Peminjaman Baru</h1>
            <p class="text-muted">Isi formulir di bawah untuk membuat peminjaman</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    <!-- Form -->
    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            <strong>Terjadi Kesalahan:</strong>
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('peminjaman.user.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="barang_id" class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                            <select
                                name="barang_id"
                                id="barang_id"
                                class="form-select @error('barang_id') is-invalid @enderror"
                                required
                            >
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs as $item)
                                    <option value="{{ $item->id }}" {{ (old('barang_id') ?? $barang?->id) == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama_barang }} (Stok: {{ $item->stok }})
                                    </option>
                                @endforeach
                            </select>
                            @error('barang_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="jumlah_pinjam" class="form-label">Jumlah Pinjam <span class="text-danger">*</span></label>
                            <input
                                type="number"
                                name="jumlah_pinjam"
                                id="jumlah_pinjam"
                                class="form-control @error('jumlah_pinjam') is-invalid @enderror"
                                value="{{ old('jumlah_pinjam', 1) }}"
                                min="1"
                                required
                            >
                            @error('jumlah_pinjam')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                                    <input
                                        type="date"
                                        name="tanggal_pinjam"
                                        id="tanggal_pinjam"
                                        class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                                        value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
                                        required
                                    >
                                    @error('tanggal_pinjam')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                                    <input
                                        type="date"
                                        name="tanggal_kembali"
                                        id="tanggal_kembali"
                                        class="form-control @error('tanggal_kembali') is-invalid @enderror"
                                        value="{{ old('tanggal_kembali') }}"
                                    >
                                    @error('tanggal_kembali')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Buat Peminjaman
                            </button>
                            <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Sidebar -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="card-title">💡 Petunjuk</h5>
                    <ul class="small">
                        <li>Pilih barang yang ingin Anda pinjam</li>
                        <li>Tentukan jumlah yang ingin dipinjam</li>
                        <li>Isi tanggal peminjaman</li>
                        <li>Tanggal kembali bersifat opsional</li>
                        <li>Klik tombol "Buat Peminjaman" untuk konfirmasi</li>
                    </ul>
                </div>
            </div>

            @if($barang)
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">ℹ️ Detail Barang</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-2">
                            <strong>Nama:</strong> {{ $barang->nama_barang }}
                        </p>
                        <p class="mb-2">
                            <strong>Kategori:</strong> {{ $barang->kategori_barang }}
                        </p>
                        <p class="mb-2">
                            <strong>Kondisi:</strong> {{ $barang->kondisi_barang }}
                        </p>
                        <p class="mb-0">
                            <strong>Stok Tersedia:</strong> <span class="badge bg-success">{{ $barang->stok }}</span>
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
