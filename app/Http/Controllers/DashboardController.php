<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalObat = Obat::count();
        $totalStokObat = Obat::sum('jumlah_stok');
        $stokMenipis = Obat::where('jumlah_stok', '<=', 5)->count();
        $totalKunjungan = Kunjungan::count();
        $kunjunganHariIni = Kunjungan::whereDate('tanggal_kunjungan', today())->count();
        $kunjunganBulanIni = Kunjungan::whereMonth('tanggal_kunjungan', now()->month)
            ->whereYear('tanggal_kunjungan', now()->year)
            ->count();

        $kunjunganTerbaru = Kunjungan::with(['siswa', 'obat'])
            ->latest('tanggal_kunjungan')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalSiswa',
            'totalObat',
            'totalStokObat',
            'stokMenipis',
            'totalKunjungan',
            'kunjunganHariIni',
            'kunjunganBulanIni',
            'kunjunganTerbaru'
        ));
    }
}