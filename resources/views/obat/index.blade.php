@extends('layouts.app')

@section('title', 'Data Obat - UKS')

@section('content')
@php($isAdmin = auth()->user()?->role === 'admin')
@php($activeSearch = $search ?? request('search'))
@php($activeKategori = $kategori ?? request('kategori'))
@php($daftarKategori = $kategoriList ?? collect())

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0 fw-bold">Data Obat & P3K</h4>
    @if ($isAdmin)
        <a href="{{ route('obat.create') }}" class="btn btn-primary">+ Tambah Obat</a>
    @endif
</div>

<form action="{{ route('obat.index') }}" method="GET" class="card shadow-sm mb-3">
    <div class="card-body row g-2 align-items-end">
        <div class="col-md-6">
            <label class="form-label small text-muted">Cari Nama Obat atau Satuan</label>
            <input type="text" name="search" class="form-control" value="{{ $activeSearch }}" placeholder="Ketik kata kunci...">
        </div>
        <div class="col-md-4">
            <label class="form-label small text-muted">Filter Kategori</label>
            <select name="kategori" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($daftarKategori as $itemKategori)
                    <option value="{{ $itemKategori }}" @selected($activeKategori === $itemKategori)>{{ $itemKategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
            <a href="{{ route('obat.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="50">No</th>
                    <th width="80">Foto</th>
                    <th>Nama Obat / P3K</th>
                    <th>Kategori</th>
                    <th>Stok Tersedia</th>
                    <th>Tanggal Kadaluarsa</th>
                    @if ($isAdmin)
                        <th width="160">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($obats as $obat)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if ($obat->foto)
                                <img src="{{ asset('storage/' . $obat->foto) }}" alt="{{ $obat->nama_obat }}" class="rounded border" style="width: 48px; height: 48px; object-fit: cover;">
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="fw-medium">{{ $obat->nama_obat }}</td>
                        <td>{{ $obat->kategori }}</td>
                        <td>{{ $obat->jumlah_stok }} {{ $obat->satuan }}</td>
                        <td>{{ $obat->tanggal_kadaluarsa ? $obat->tanggal_kadaluarsa->format('d/m/Y') : '-' }}</td>
                        @if ($isAdmin)
                            <td>
                                <a href="{{ route('obat.edit', $obat) }}" class="btn btn-sm btn-warning">Edit</a>
                                <button type="button"
                                    class="btn btn-sm btn-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal"
                                    data-action="{{ route('obat.destroy', $obat) }}"
                                    data-name="Obat: {{ $obat->nama_obat }} ({{ $obat->jumlah_stok }} {{ $obat->satuan }})"
                                    data-note="Obat yang sudah tercatat di riwayat kunjungan tidak dapat dihapus.">
                                    Hapus
                                </button>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $isAdmin ? 7 : 6 }}" class="text-center text-muted py-3">Belum ada data obat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection