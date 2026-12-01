@extends('layouts.app')

@section('title', 'Catat Kunjungan - UKS')

@section('content')
<h4 class="mb-3 fw-bold">Catat Kunjungan Siswa</h4>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('kunjungan.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Siswa</label>
                <select name="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach ($siswas as $siswa)
                        <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                            {{ $siswa->nama }} ({{ $siswa->kelas }} - {{ $siswa->jurusan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal & Waktu Kunjungan</label>
                <input type="datetime-local" name="tanggal_kunjungan" class="form-control @error('tanggal_kunjungan') is-invalid @enderror" value="{{ old('tanggal_kunjungan', now()->format('Y-m-d\TH:i')) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Keluhan</label>
                <textarea name="keluhan" rows="3" class="form-control @error('keluhan') is-invalid @enderror" placeholder="Tuliskan keluhan siswa..." required>{{ old('keluhan') }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label">Obat Diberikan</label>
                    <select name="obat_id" class="form-select @error('obat_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Obat --</option>
                        @foreach ($obats as $obat)
                            <option value="{{ $obat->id }}" {{ old('obat_id') == $obat->id ? 'selected' : '' }}>
                                {{ $obat->nama_obat }} (Stok: {{ $obat->jumlah_stok }} {{ $obat->satuan }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Jumlah Obat</label>
                    <input type="number" name="jumlah_obat" min="1" class="form-control @error('jumlah_obat') is-invalid @enderror" value="{{ old('jumlah_obat', 1) }}" required>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Kunjungan</button>
                <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection