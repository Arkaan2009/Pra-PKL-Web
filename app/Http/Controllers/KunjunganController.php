<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $tanggal = $request->input('tanggal');

        $kunjungans = Kunjungan::with(['siswa', 'obat'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('keluhan', 'like', "%{$search}%")
                        ->orWhereHas('siswa', function ($s) use ($search) {
                            $s->where('nama', 'like', "%{$search}%")
                                ->orWhere('kelas', 'like', "%{$search}%")
                                ->orWhere('jurusan', 'like', "%{$search}%");
                        })
                        ->orWhereHas('obat', function ($o) use ($search) {
                            $o->where('nama_obat', 'like', "%{$search}%")
                                ->orWhere('kategori', 'like', "%{$search}%");
                        });
                });
            })
            ->when($tanggal, function ($query, $tanggal) {
                $query->whereDate('tanggal_kunjungan', $tanggal);
            })
            ->latest('tanggal_kunjungan')
            ->get();

        return view('kunjungan.index', compact('kunjungans', 'search', 'tanggal'));
    }

    public function exportPdf(Request $request)
    {
        $search = $request->input('search');
        $tanggal = $request->input('tanggal');

        $kunjungans = Kunjungan::with(['siswa', 'obat'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('keluhan', 'like', "%{$search}%")
                        ->orWhereHas('siswa', function ($s) use ($search) {
                            $s->where('nama', 'like', "%{$search}%")
                                ->orWhere('kelas', 'like', "%{$search}%")
                                ->orWhere('jurusan', 'like', "%{$search}%");
                        })
                        ->orWhereHas('obat', function ($o) use ($search) {
                            $o->where('nama_obat', 'like', "%{$search}%")
                                ->orWhere('kategori', 'like', "%{$search}%");
                        });
                });
            })
            ->when($tanggal, function ($query, $tanggal) {
                $query->whereDate('tanggal_kunjungan', $tanggal);
            })
            ->latest('tanggal_kunjungan')
            ->get();

        $pdf = Pdf::loadView('kunjungan.pdf', compact('kunjungans', 'search', 'tanggal'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-kunjungan-uks-' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $search = $request->input('search');
        $tanggal = $request->input('tanggal');

        $kunjungans = Kunjungan::with(['siswa', 'obat'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('keluhan', 'like', "%{$search}%")
                        ->orWhereHas('siswa', function ($s) use ($search) {
                            $s->where('nama', 'like', "%{$search}%")
                                ->orWhere('kelas', 'like', "%{$search}%")
                                ->orWhere('jurusan', 'like', "%{$search}%");
                        })
                        ->orWhereHas('obat', function ($o) use ($search) {
                            $o->where('nama_obat', 'like', "%{$search}%")
                                ->orWhere('kategori', 'like', "%{$search}%");
                        });
                });
            })
            ->when($tanggal, function ($query, $tanggal) {
                $query->whereDate('tanggal_kunjungan', $tanggal);
            })
            ->latest('tanggal_kunjungan')
            ->get();

        $fileName = 'laporan-kunjungan-uks-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($kunjungans) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar huruf/simbol rapi di Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'No',
                'Tanggal & Waktu',
                'Nama Siswa',
                'Kelas',
                'Jurusan',
                'Keluhan',
                'Obat Diberikan',
                'Jumlah Obat',
                'Satuan',
            ], ';');

            foreach ($kunjungans as $index => $item) {
                fputcsv($handle, [
                    $index + 1,
                    $item->tanggal_kunjungan->format('d/m/Y H:i'),
                    $item->siswa->nama ?? '-',
                    $item->siswa->kelas ?? '-',
                    $item->siswa->jurusan ?? '-',
                    $item->keluhan,
                    $item->obat->nama_obat ?? '-',
                    $item->jumlah_obat,
                    $item->obat->satuan ?? '-',
                ], ';');
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function create()
    {
        $siswas = Siswa::orderBy('nama')->get();
        $obats = Obat::where('jumlah_stok', '>', 0)->orderBy('nama_obat')->get();

        return view('kunjungan.create', compact('siswas', 'obats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'obat_id' => 'required|exists:obats,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|string',
            'jumlah_obat' => 'required|integer|min:1',
        ]);

        $obat = Obat::findOrFail($validated['obat_id']);
        if ($obat->jumlah_stok < $validated['jumlah_obat']) {
            return back()
                ->withInput()
                ->withErrors(['jumlah_obat' => 'Stok obat tidak mencukupi (tersedia: ' . $obat->jumlah_stok . ' ' . $obat->satuan . ').']);
        }

        DB::transaction(function () use ($validated, $obat) {
            Kunjungan::create($validated);
            $obat->decrement('jumlah_stok', $validated['jumlah_obat']);
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil dicatat.');
    }

    public function edit(Kunjungan $kunjungan)
    {
        $siswas = Siswa::orderBy('nama')->get();
        $obats = Obat::orderBy('nama_obat')->get();

        return view('kunjungan.edit', compact('kunjungan', 'siswas', 'obats'));
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'obat_id' => 'required|exists:obats,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|string',
            'jumlah_obat' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated, $kunjungan) {
            $obatLama = Obat::findOrFail($kunjungan->obat_id);
            $obatLama->increment('jumlah_stok', $kunjungan->jumlah_obat);

            $obatBaru = Obat::findOrFail($validated['obat_id']);
            if ($obatBaru->jumlah_stok < $validated['jumlah_obat']) {
                $obatLama->decrement('jumlah_stok', $kunjungan->jumlah_obat);
                throw ValidationException::withMessages([
                    'jumlah_obat' => 'Stok obat tidak mencukupi (tersedia: ' . $obatBaru->jumlah_stok . ' ' . $obatBaru->satuan . ').',
                ]);
            }

            $kunjungan->update($validated);
            $obatBaru->decrement('jumlah_stok', $validated['jumlah_obat']);
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        DB::transaction(function () use ($kunjungan) {
            $obat = Obat::find($kunjungan->obat_id);
            if ($obat) {
                $obat->increment('jumlah_stok', $kunjungan->jumlah_obat);
            }
            $kunjungan->delete();
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil dihapus.');
    }
}