@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Tambah Peminjaman Baru</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route($storeRoute ?? 'peminjaman.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="peminjam_id" class="form-label">Peminjam</label>
                            <select class="form-select @error('peminjam_id') is-invalid @enderror"
                                    id="peminjam_id" name="peminjam_id" required>
                                <option value="">Pilih Peminjam</option>
                                @foreach($peminjams as $peminjam)
                                    <option value="{{ $peminjam->id }}" {{ old('peminjam_id') == $peminjam->id ? 'selected' : '' }}>
                                        {{ $peminjam->nama_peminjam }} ({{ $peminjam->kelas }} - {{ $peminjam->jurusan }})
                                    </option>
                                @endforeach
                            </select>
                            @error('peminjam_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="barang_id" class="form-label">Barang</label>
                            <select class="form-select @error('barang_id') is-invalid @enderror"
                                    id="barang_id" name="barang_id" required onchange="updateStok()">
                                <option value="">Pilih Barang</option>
                                @foreach($barangs as $barang)
                                    <option value="{{ $barang->id }}" data-stok="{{ $barang->stok }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                                        {{ $barang->nama_barang }} (Stok: {{ $barang->stok }})
                                    </option>
                                @endforeach
                            </select>
                            @error('barang_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="jumlah_pinjam" class="form-label">Jumlah Pinjam</label>
                            <div class="input-group">
                                <input type="number" class="form-control @error('jumlah_pinjam') is-invalid @enderror"
                                       id="jumlah_pinjam" name="jumlah_pinjam" value="{{ old('jumlah_pinjam') }}"
                                       min="1" required onchange="validateStok()">
                                <span class="input-group-text" id="stok_info">Stok: -</span>
                            </div>
                            @error('jumlah_pinjam')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                            <input type="date" class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                                   id="tanggal_pinjam" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                            @error('tanggal_pinjam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_kembali" class="form-label">Tanggal Kembali (Opsional)</label>
                            <input type="date" class="form-control @error('tanggal_kembali') is-invalid @enderror"
                                   id="tanggal_kembali" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}">
                            @error('tanggal_kembali')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-sm-flex justify-content-sm-end">
                            <a href="{{ route($indexRoute ?? 'peminjaman.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Peminjaman</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateStok() {
    const barangSelect = document.getElementById('barang_id');
    const selectedOption = barangSelect.options[barangSelect.selectedIndex];
    const stok = selectedOption.getAttribute('data-stok');
    document.getElementById('stok_info').textContent = 'Stok: ' + stok;
    document.getElementById('jumlah_pinjam').max = stok;
}

function validateStok() {
    const jumlah = parseInt(document.getElementById('jumlah_pinjam').value);
    const barangSelect = document.getElementById('barang_id');
    const selectedOption = barangSelect.options[barangSelect.selectedIndex];
    const stok = parseInt(selectedOption.getAttribute('data-stok'));

    if (jumlah > stok) {
        document.getElementById('jumlah_pinjam').value = stok;
        alert('Jumlah pinjam tidak boleh melebihi stok yang tersedia!');
    }
}

// Update stok info saat halaman dimuat
updateStok();
</script>
@endsection
