@extends('layouts.app')

@section('title', 'Tambah Obat - UKS')

@section('content')
<h4 class="mb-3 fw-bold">Tambah Data Obat & P3K</h4>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('obat.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Obat / Perlengkapan P3K</label>
                <input type="text" name="nama_obat" class="form-control @error('nama_obat') is-invalid @enderror" value="{{ old('nama_obat') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control @error('kategori') is-invalid @enderror" value="{{ old('kategori') }}" placeholder="Contoh: Obat Demam, Obat Maag, Perlengkapan P3K" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jumlah Stok</label>
                    <input type="number" name="jumlah_stok" min="0" class="form-control @error('jumlah_stok') is-invalid @enderror" value="{{ old('jumlah_stok', 0) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Satuan</label>
                    <input type="text" name="satuan" class="form-control @error('satuan') is-invalid @enderror" value="{{ old('satuan') }}" placeholder="Contoh: tablet, pcs, botol" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Kadaluarsa (Opsional)</label>
                <input type="date" name="tanggal_kadaluarsa" class="form-control @error('tanggal_kadaluarsa') is-invalid @enderror" value="{{ old('tanggal_kadaluarsa') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Foto Obat (Opsional, maks 2MB)</label>
                <input type="file" name="foto" accept="image/jpg,image/jpeg,image/png,image/webp" class="form-control @error('foto') is-invalid @enderror">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('obat.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection