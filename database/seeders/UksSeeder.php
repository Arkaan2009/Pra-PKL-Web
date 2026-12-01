<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class UksSeeder extends Seeder
{
    public function run(): void
    {
        $ahmad = Siswa::create([
            'nama' => 'Ahmad Fauzan',
            'kelas' => 'XI PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'L',
            'no_hp' => '081234567890',
        ]);

        Siswa::create([
            'nama' => 'Rizky Pratama',
            'kelas' => 'XI PPLG 2',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'L',
            'no_hp' => '081234567891',
        ]);

        $dinda = Siswa::create([
            'nama' => 'Dinda Putri',
            'kelas' => 'XI PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'P',
            'no_hp' => '081234567892',
        ]);

        $paracetamol = Obat::create([
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => 50,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => now()->addYear()->toDateString(),
        ]);

        Obat::create([
            'nama_obat' => 'Antasida',
            'kategori' => 'Obat Maag',
            'jumlah_stok' => 30,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => now()->addYear()->toDateString(),
        ]);

        $plester = Obat::create([
            'nama_obat' => 'Plester Luka',
            'kategori' => 'Perlengkapan P3K',
            'jumlah_stok' => 100,
            'satuan' => 'pcs',
            'tanggal_kadaluarsa' => now()->addYears(2)->toDateString(),
        ]);

        Kunjungan::create([
            'siswa_id' => $ahmad->id,
            'obat_id' => $paracetamol->id,
            'tanggal_kunjungan' => now(),
            'keluhan' => 'Demam ringan dan pusing',
            'jumlah_obat' => 1,
        ]);

        Kunjungan::create([
            'siswa_id' => $dinda->id,
            'obat_id' => $plester->id,
            'tanggal_kunjungan' => now(),
            'keluhan' => 'Luka gores ringan di tangan',
            'jumlah_obat' => 2,
        ]);
    }
}