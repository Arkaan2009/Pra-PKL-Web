<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kunjungan UKS</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0d9488;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header h2 {
            margin: 0 0 4px 0;
            color: #0f766e;
            font-size: 16px;
        }
        .header p {
            margin: 0;
            color: #475569;
            font-size: 11px;
        }
        .meta {
            margin-bottom: 10px;
            font-size: 10px;
            color: #475569;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #0d9488;
            color: #ffffff;
            text-align: left;
            padding: 7px 8px;
            border: 1px solid #0f766e;
            font-size: 10px;
        }
        td {
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }
        tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .footer {
            margin-top: 24px;
            text-align: right;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN RIWAYAT KUNJUNGAN UNIT KESEHATAN SEKOLAH (UKS)</h2>
        <p>Rekapitulasi Pelayanan Kesehatan & Pemberian Obat Siswa</p>
    </div>

    <div class="meta">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }} WITA
        @if (!empty($tanggal))
            &bull; Filter Tanggal: <strong>{{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}</strong>
        @endif
        @if (!empty($search))
            &bull; Kata Kunci: <strong>"{{ $search }}"</strong>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th width="110">Tanggal & Waktu</th>
                <th width="145">Nama Siswa</th>
                <th width="115">Kelas & Jurusan</th>
                <th>Keluhan</th>
                <th width="150">Obat Diberikan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kunjungans as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->tanggal_kunjungan->format('d/m/Y H:i') }}</td>
                    <td>{{ $item->siswa->nama ?? '-' }}</td>
                    <td>{{ $item->siswa->kelas ?? '-' }} ({{ $item->siswa->jurusan ?? '-' }})</td>
                    <td>{{ $item->keluhan }}</td>
                    <td>{{ $item->obat->nama_obat ?? '-' }} ({{ $item->jumlah_obat }} {{ $item->obat->satuan ?? '' }})</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 14px;">Tidak ada data kunjungan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Petugas UKS,</p>
        <br><br><br>
        <p><strong>_________________________</strong></p>
    </div>
</body>
</html>