@extends('layouts.app')

@section('title', 'Riwayat Kunjungan - UKS')

@section('content')
@php($activeSearch = $search ?? request('search'))
@php($activeTanggal = $tanggal ?? request('tanggal'))

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="mb-0 fw-bold">Riwayat Kunjungan UKS</h4>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exportExcelModal">
            <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel
        </button>
        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#exportPdfModal">
            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
        </button>
        <a href="{{ route('kunjungan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Catat Kunjungan
        </a>
    </div>
</div>

<form action="{{ route('kunjungan.index') }}" method="GET" class="card shadow-sm mb-3">
    <div class="card-body row g-2 align-items-end">
        <div class="col-md-6">
            <label class="form-label small text-muted">Cari Nama Siswa, Kelas, Jurusan, Keluhan, atau Obat</label>
            <input type="text" name="search" class="form-control" value="{{ $activeSearch }}" placeholder="Ketik kata kunci...">
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted">Filter Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $activeTanggal }}">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
            <a href="{{ route('kunjungan.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="50">No</th>
                    <th>Tanggal & Waktu</th>
                    <th>Nama Siswa</th>
                    <th>Kelas / Jurusan</th>
                    <th>Keluhan</th>
                    <th>Obat Diberikan</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kunjungans as $kunjungan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $kunjungan->tanggal_kunjungan->format('d/m/Y H:i') }}</td>
                        <td class="fw-medium">{{ $kunjungan->siswa->nama ?? '-' }}</td>
                        <td>{{ $kunjungan->siswa->kelas ?? '-' }} ({{ $kunjungan->siswa->jurusan ?? '-' }})</td>
                        <td>{{ $kunjungan->keluhan }}</td>
                        <td>
                            {{ $kunjungan->obat->nama_obat ?? '-' }}
                            <span class="badge bg-secondary">{{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat->satuan ?? '' }}</span>
                        </td>
                        <td>
                            <a href="{{ route('kunjungan.edit', $kunjungan) }}" class="btn btn-sm btn-warning">Edit</a>
                            <button type="button"
                                class="btn btn-sm btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal"
                                data-action="{{ route('kunjungan.destroy', $kunjungan) }}"
                                data-name="Kunjungan: {{ $kunjungan->siswa->nama ?? '-' }} ({{ $kunjungan->tanggal_kunjungan->format('d/m/Y H:i') }})"
                                data-note="Stok obat ({{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat->satuan ?? '' }}) akan otomatis dikembalikan.">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-3">Belum ada data kunjungan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Konfirmasi Export Excel -->
<div class="modal fade" id="exportExcelModal" tabindex="-1" aria-labelledby="exportExcelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="exportExcelModalLabel">
                    <i class="bi bi-file-earmark-excel-fill text-success me-1"></i> Konfirmasi Export Excel
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Apakah kamu yakin ingin mengunduh laporan kunjungan UKS ke format Excel (.csv) sekarang?</p>
                <div class="p-3 rounded-3 bg-light border small">
                    <div class="fw-semibold mb-1 text-secondary">Data yang akan diexport:</div>
                    <div>Jumlah baris tampil: <strong>{{ $kunjungans->count() }} data</strong></div>
                    @if (!empty($activeTanggal))
                        <div>Filter tanggal: <strong>{{ \Carbon\Carbon::parse($activeTanggal)->format('d/m/Y') }}</strong></div>
                    @endif
                    @if (!empty($activeSearch))
                        <div>Kata kunci: <strong>"{{ $activeSearch }}"</strong></div>
                    @endif
                    @if (empty($activeTanggal) && empty($activeSearch))
                        <div class="text-muted">Semua data kunjungan (tanpa filter)</div>
                    @endif
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <a href="{{ route('kunjungan.export-excel', request()->only(['search', 'tanggal'])) }}" class="btn btn-success" onclick="var m = bootstrap.Modal.getInstance(document.getElementById('exportExcelModal')); if (m) m.hide();">
                    <i class="bi bi-download me-1"></i> Ya, Export Excel
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Export PDF -->
<div class="modal fade" id="exportPdfModal" tabindex="-1" aria-labelledby="exportPdfModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="exportPdfModalLabel">
                    <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> Konfirmasi Cetak Laporan PDF
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Apakah kamu yakin ingin mencetak laporan kunjungan UKS ke file PDF sekarang?</p>
                <div class="p-3 rounded-3 bg-light border small">
                    <div class="fw-semibold mb-1 text-secondary">Data yang akan dicetak:</div>
                    <div>Jumlah baris tampil: <strong>{{ $kunjungans->count() }} data</strong></div>
                    @if (!empty($activeTanggal))
                        <div>Filter tanggal: <strong>{{ \Carbon\Carbon::parse($activeTanggal)->format('d/m/Y') }}</strong></div>
                    @endif
                    @if (!empty($activeSearch))
                        <div>Kata kunci: <strong>"{{ $activeSearch }}"</strong></div>
                    @endif
                    @if (empty($activeTanggal) && empty($activeSearch))
                        <div class="text-muted">Semua data kunjungan (tanpa filter)</div>
                    @endif
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <a href="{{ route('kunjungan.export-pdf', request()->only(['search', 'tanggal'])) }}" class="btn btn-danger" onclick="var m = bootstrap.Modal.getInstance(document.getElementById('exportPdfModal')); if (m) m.hide();">
                    <i class="bi bi-download me-1"></i> Ya, Cetak PDF
                </a>
            </div>
        </div>
    </div>
</div>
@endsection