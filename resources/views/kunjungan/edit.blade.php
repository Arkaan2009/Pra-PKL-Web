@extends('layouts.app')

@section('title', 'Edit Kunjungan - UKS')

@section('content')
<h4 class="mb-3 fw-bold">Edit Data Kunjungan</h4>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('kunjungan.update', $kunjungan) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Siswa</label>
                <select name="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror" required>
                    @foreach ($siswas as $siswa)
                        <option value="{{ $siswa->id }}" {{ old('siswa_id', $kunjungan->siswa_id) == $siswa->id ? 'selected' : '' }}>
                            {{ $siswa->nama }} ({{ $siswa->kelas }} - {{ $siswa->jurusan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal & Waktu Kunjungan</label>
                <input type="datetime-local" name="tanggal_kunjungan" class="form-control @error('tanggal_kunjungan') is-invalid @enderror" value="{{ old('tanggal_kunjungan', $kunjungan->tanggal_kunjungan->format('Y-m-d\TH:i')) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Keluhan</label>
                <textarea name="keluhan" rows="3" class="form-control @error('keluhan') is-invalid @enderror" required>{{ old('keluhan', $kunjungan->keluhan) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label">Obat Diberikan</label>
                    <select name="obat_id" class="form-select @error('obat_id') is-invalid @enderror" required>
                        @foreach ($obats as $obat)
                            <option value="{{ $obat->id }}" {{ old('obat_id', $kunjungan->obat_id) == $obat->id ? 'selected' : '' }}>
                                {{ $obat->nama_obat }} (Stok: {{ $obat->jumlah_stok }} {{ $obat->satuan }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Jumlah Obat</label>
                    <input type="number" name="jumlah_obat" min="1" class="form-control @error('jumlah_obat') is-invalid @enderror" value="{{ old('jumlah_obat', $kunjungan->jumlah_obat) }}" required>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Kunjungan</button>
                <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection