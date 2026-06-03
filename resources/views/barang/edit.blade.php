@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Edit Barang: {{ $barang->nama_barang }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route($updateRoute ?? 'barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nama_barang" class="form-label">Nama Barang</label>
                            <input type="text" class="form-control @error('nama_barang') is-invalid @enderror"
                                   id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required>
                            @error('nama_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kategori_barang" class="form-label">Kategori Barang</label>
                            <input type="text" class="form-control @error('kategori_barang') is-invalid @enderror"
                                   id="kategori_barang" name="kategori_barang" value="{{ old('kategori_barang', $barang->kategori_barang) }}" required>
                            @error('kategori_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="stok" class="form-label">Stok</label>
                            <input type="number" class="form-control @error('stok') is-invalid @enderror"
                                   id="stok" name="stok" value="{{ old('stok', $barang->stok) }}" min="0" required>
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kondisi_barang" class="form-label">Kondisi Barang</label>
                            <select class="form-select @error('kondisi_barang') is-invalid @enderror"
                                    id="kondisi_barang" name="kondisi_barang" required>
                                <option value="Baik" {{ old('kondisi_barang', $barang->kondisi_barang) == 'Baik' ? 'selected' : '' }}>Baik</option>
                                <option value="Rusak Ringan" {{ old('kondisi_barang', $barang->kondisi_barang) == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                <option value="Rusak Berat" {{ old('kondisi_barang', $barang->kondisi_barang) == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                            </select>
                            @error('kondisi_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="foto_barang" class="form-label">Foto Barang</label>
                            @if($barang->foto_barang)
                                <div class="mb-2">
                                    <img src="{{ asset($barang->foto_barang) }}" alt="Foto Barang" style="max-height: 150px; max-width: 150px; border-radius: 5px;">
                                </div>
                            @endif
                            <input type="file" class="form-control @error('foto_barang') is-invalid @enderror"
                                   id="foto_barang" name="foto_barang" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG, GIF (Max 2MB) - Kosongkan jika tidak ingin mengubah</small>
                            @error('foto_barang')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-sm-flex justify-content-sm-end">
                            <a href="{{ route($indexRoute ?? 'barang.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Perbarui Barang</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
