<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Pinjam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeminjamanController extends Controller
{
    public function index()
    {
        return view('Pinjam.pinjam');
    }

    public function aksiAutoComplete(Request $request)
    {
        $data = DB::table('mahasiswas')
            ->select('nim as value', 'nama_mhs as label')
            ->when($request->filled('search'), function ($q) use ($request) {
                $escaped = addcslashes($request->input('search'), '%_\\');
                $q->where('nama_mhs', 'like', "%{$escaped}%");
            })
            ->orderBy('nama_mhs')
            ->limit(5)
            ->get();

        return response()->json($data);
    }

    public function getDataBuku(Request $request)
    {
        $data = Buku::select('kode_buku as value', 'judul_buku as label', 'jumlah')
            ->when($request->filled('search'), function ($q) use ($request) {
                $escaped = addcslashes($request->input('search'), '%_\\');
                $q->where('judul_buku', 'like', "%{$escaped}%");
            })
            ->orderBy('judul_buku')
            ->limit(5)
            ->get();

        return response()->json($data);
    }

    public function store(Request $request)
    {
        $kodeBukuCount = is_array($request->input('kode_buku')) ? count($request->input('kode_buku')) : 0;

        $validated = $request->validate([
            'nim' => 'required|exists:mahasiswas,nim',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'pegawai_id' => 'required|integer',
            'kode_buku' => 'required|array|min:1',
            'kode_buku.*' => 'required|distinct|exists:bukus,kode_buku',
            'jml_pinjam' => 'required|array|size:' . $kodeBukuCount,
            'jml_pinjam.*' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated) {
            $pinjam = Pinjam::create([
                'nim' => $validated['nim'],
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_kembali' => $validated['tanggal_kembali'],
                'pegawai_id' => $validated['pegawai_id'],
            ]);

            foreach ($validated['kode_buku'] as $i => $kode) {
                $qty = (int) $validated['jml_pinjam'][$i];
                $buku = Buku::where('kode_buku', $kode)->lockForUpdate()->first();

                if (!$buku || $buku->jumlah < $qty) {
                    $judul = $buku->judul_buku ?? $kode;
                    $sisa = $buku->jumlah ?? 0;
                    throw ValidationException::withMessages([
                        'jml_pinjam' => "Stok buku {$judul} tidak mencukupi (tersisa {$sisa}).",
                    ]);
                }

                $pinjam->detil()->attach($kode, [
                    'jml_pinjam' => $qty,
                    'status' => 1,
                ]);

                $buku->decrement('jumlah', $qty);
            }
        });

        return redirect('/')->with('success', 'Peminjaman berhasil disimpan.');
    }

    public function indexKembali()
    {
        return view('pinjam.kembali');
    }

    public function show($nim)
    {
        try {
            // Sesuaikan nama tabel ('pinjams', 'detil_pinjams', 'bukus') & kolom FK jika berbeda
            $rows = DB::table('detil_pinjams')
                ->join('pinjams', 'detil_pinjams.pinjam_id', '=', 'pinjams.id')
                ->join('bukus', 'detil_pinjams.kode_buku', '=', 'bukus.kode_buku')
                ->where('pinjams.nim', $nim)
                ->where('detil_pinjams.status', 1)
                ->select(
                    'detil_pinjams.id as detil_id',
                    'pinjams.id as pinjam_id',
                    'bukus.kode_buku',
                    'bukus.judul_buku',
                    'detil_pinjams.jml_pinjam',
                    'pinjams.tanggal_pinjam',
                    'pinjams.tanggal_kembali'
                )
                ->get();

            return response()->json($rows);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function showKembali(Request $request)
    {
        $checked = array_map('strval', $request->input('kembali', []));
        $pinjamIds = $request->input('pinjam_id', []);
        $kodeBukus = $request->input('kode_buku', []);

        DB::transaction(function () use ($checked, $pinjamIds, $kodeBukus) {
            foreach ($checked as $idx) {
                $i = (int) $idx - 1;
                if (!isset($pinjamIds[$i], $kodeBukus[$i])) {
                    continue;
                }

                $pinjam = Pinjam::find($pinjamIds[$i]);
                $buku = $pinjam?->detil()
                    ->where('bukus.kode_buku', $kodeBukus[$i])
                    ->wherePivot('status', 1)
                    ->lockForUpdate()
                    ->first();

                if (!$buku) {
                    continue;
                }

                $pinjam->detil()->updateExistingPivot($kodeBukus[$i], ['status' => 2]);

                Buku::where('kode_buku', $kodeBukus[$i])
                    ->lockForUpdate()
                    ->first()
                    ?->increment('jumlah', (int) $buku->pivot->jml_pinjam);
            }
        });

        return redirect('/kembali')->with('success', 'Pengembalian buku berhasil diproses.');
    }
}