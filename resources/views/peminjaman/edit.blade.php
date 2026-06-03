@extends('layouts.app')

@section('title', 'Edit Peminjaman')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Edit Peminjaman</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route($updateRoute ?? 'peminjaman.update', $peminjaman->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="peminjam_nama" class="form-label">Peminjam</label>
                            <input type="text" class="form-control" id="peminjam_nama"
                                   value="{{ $peminjaman->peminjam->nama_peminjam }}" disabled>
                        </div>

                        <div class="mb-3">
                            <label for="barang_nama" class="form-label">Barang</label>
                            <input type="text" class="form-control" id="barang_nama"
                                   value="{{ $peminjaman->barang->nama_barang }}" disabled>
                        </div>

                        <div class="mb-3">
                            <label for="jumlah_pinjam" class="form-label">Jumlah Pinjam</label>
                            <input type="number" class="form-control" id="jumlah_pinjam"
                                   value="{{ $peminjaman->jumlah_pinjam }}" disabled>
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                            <input type="date" class="form-control" id="tanggal_pinjam"
                                   value="{{ $peminjaman->tanggal_pinjam }}" disabled>
                        </div>

                        <div class="mb-3">
                            <label for="status_peminjaman" class="form-label">Status Peminjaman</label>
                            <select class="form-select @error('status_peminjaman') is-invalid @enderror"
                                    id="status_peminjaman" name="status_peminjaman" required onchange="handleStatusChange()">
                                <option value="dipinjam" {{ $peminjaman->status_peminjaman == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                <option value="dikembalikan" {{ $peminjaman->status_peminjaman == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                                <option value="terlambat" {{ $peminjaman->status_peminjaman == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                            </select>
                            @error('status_peminjaman')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3" id="tanggal_kembali_section" style="display: none;">
                            <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                            <input type="date" class="form-control @error('tanggal_kembali') is-invalid @enderror"
                                   id="tanggal_kembali" name="tanggal_kembali"
                                   value="{{ $peminjaman->tanggal_kembali ? $peminjaman->tanggal_kembali : '' }}">
                            @error('tanggal_kembali')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            Ketika Anda mengubah status menjadi "Dikembalikan", stok barang akan otomatis bertambah kembali sebanyak {{ $peminjaman->jumlah_pinjam }} unit.
                        </div>

                        <div class="d-grid gap-2 d-sm-flex justify-content-sm-end">
                            <a href="{{ route($indexRoute ?? 'peminjaman.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Perbarui Peminjaman</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function handleStatusChange() {
    const status = document.getElementById('status_peminjaman').value;
    const section = document.getElementById('tanggal_kembali_section');

    if (status === 'dikembalikan' || status === 'terlambat') {
        section.style.display = 'block';
    } else {
        section.style.display = 'none';
    }
}

// Initialize on page load
handleStatusChange();
</script>
@endsection
