@extends('layouts.app')

@section('title', 'Dashboard Statistik - UKS')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="mb-1 fw-bold">Dashboard Statistik UKS</h4>
        <p class="text-muted small mb-0">Ringkasan data siswa, ketersediaan obat, dan riwayat kunjungan</p>
    </div>
    <a href="{{ route('kunjungan.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Catat Kunjungan
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-medium">Total Siswa Terdaftar</div>
                    <h3 class="fw-bold mb-1 mt-1">{{ $totalSiswa }}</h3>
                    <a href="{{ route('siswa.index') }}" class="small text-decoration-none text-primary fw-semibold">
                        Lihat data siswa <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-3" style="width: 48px; height: 48px; background: #ccfbf1; color: #0f766e;">
                    <i class="bi bi-people-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-medium">Jenis Obat & P3K</div>
                    <h3 class="fw-bold mb-1 mt-1">{{ $totalObat }}</h3>
                    <div class="small text-muted">
                        Total stok: <strong>{{ $totalStokObat }}</strong>
                        @if ($stokMenipis > 0)
                            &bull; <span class="text-danger fw-semibold">{{ $stokMenipis }} menipis</span>
                        @endif
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-3" style="width: 48px; height: 48px; background: #e0f2fe; color: #0369a1;">
                    <i class="bi bi-capsule fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-medium">Kunjungan Hari Ini</div>
                    <h3 class="fw-bold mb-1 mt-1 text-primary">{{ $kunjunganHariIni }}</h3>
                    <div class="small text-muted">Bulan ini: <strong>{{ $kunjunganBulanIni }}</strong> kunjungan</div>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-3" style="width: 48px; height: 48px; background: #fef3c7; color: #b45309;">
                    <i class="bi bi-calendar-check-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-medium">Total Semua Kunjungan</div>
                    <h3 class="fw-bold mb-1 mt-1">{{ $totalKunjungan }}</h3>
                    <a href="{{ route('kunjungan.index') }}" class="small text-decoration-none text-primary fw-semibold">
                        Lihat riwayat <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-3" style="width: 48px; height: 48px; background: #ede9fe; color: #6d28d9;">
                    <i class="bi bi-clipboard2-pulse-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">
            <i class="bi bi-clock-history me-2 text-primary"></i>{{ $kunjunganTerbaru->count() }} Kunjungan Terbaru
        </span>
        <a href="{{ route('kunjungan.index') }}" class="btn btn-sm btn-outline-secondary">Semua Data</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Tanggal & Waktu</th>
                    <th>Nama Siswa</th>
                    <th>Kelas / Jurusan</th>
                    <th>Keluhan</th>
                    <th>Obat Diberikan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kunjunganTerbaru as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->tanggal_kunjungan->format('d/m/Y H:i') }}</td>
                        <td class="fw-medium">{{ $item->siswa->nama ?? '-' }}</td>
                        <td>{{ $item->siswa->kelas ?? '-' }} ({{ $item->siswa->jurusan ?? '-' }})</td>
                        <td>{{ $item->keluhan }}</td>
                        <td>
                            {{ $item->obat->nama_obat ?? '-' }}
                            <span class="badge rounded-pill text-bg-light border ms-1">
                                {{ $item->jumlah_obat }} {{ $item->obat->satuan ?? '' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data kunjungan tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection