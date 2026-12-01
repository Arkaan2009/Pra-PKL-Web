@extends('layouts.app')

@section('title', 'Data Siswa - UKS')

@section('content')
@php($isAdmin = auth()->user()?->role === 'admin')
@php($activeSearch = $search ?? request('search'))
@php($activeKelas = $kelas ?? request('kelas'))
@php($activeJurusan = $jurusan ?? request('jurusan'))
@php($daftarKelas = $kelasList ?? collect())
@php($daftarJurusan = $jurusanList ?? collect())

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0 fw-bold">Data Siswa</h4>
    @if ($isAdmin)
        <a href="{{ route('siswa.create') }}" class="btn btn-primary">+ Tambah Siswa</a>
    @endif
</div>

<form action="{{ route('siswa.index') }}" method="GET" class="card shadow-sm mb-3">
    <div class="card-body row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small text-muted">Cari Nama Siswa atau No. HP</label>
            <input type="text" name="search" class="form-control" value="{{ $activeSearch }}" placeholder="Ketik kata kunci...">
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted">Filter Kelas</label>
            <select name="kelas" class="form-select">
                <option value="">Semua Kelas</option>
                @foreach ($daftarKelas as $itemKelas)
                    <option value="{{ $itemKelas }}" @selected($activeKelas === $itemKelas)>{{ $itemKelas }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted">Filter Jurusan</label>
            <select name="jurusan" class="form-select">
                <option value="">Semua Jurusan</option>
                @foreach ($daftarJurusan as $itemJurusan)
                    <option value="{{ $itemJurusan }}" @selected($activeJurusan === $itemJurusan)>{{ $itemJurusan }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
            <a href="{{ route('siswa.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="50">No</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>JK</th>
                    <th>No. HP</th>
                    @if ($isAdmin)
                        <th width="160">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($siswas as $siswa)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-medium">{{ $siswa->nama }}</td>
                        <td>{{ $siswa->kelas }}</td>
                        <td>{{ $siswa->jurusan }}</td>
                        <td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        <td>{{ $siswa->no_hp ?? '-' }}</td>
                        @if ($isAdmin)
                            <td>
                                <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-sm btn-warning">Edit</a>
                                <button type="button"
                                    class="btn btn-sm btn-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal"
                                    data-action="{{ route('siswa.destroy', $siswa) }}"
                                    data-name="Siswa: {{ $siswa->nama }} ({{ $siswa->kelas }})"
                                    data-note="Riwayat kunjungan terkait siswa ini juga akan ikut terhapus.">
                                    Hapus
                                </button>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $isAdmin ? 7 : 6 }}" class="text-center text-muted py-3">Belum ada data siswa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection