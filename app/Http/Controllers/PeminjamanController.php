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
        $search = $request->search;

        $cari = DB::table('mahasiswas')
            ->select('nama_mhs', 'nim')
            ->when($search !== '' && $search !== null, function ($q) use ($search) {
                $q->where('nama_mhs', 'like', '%' . $search . '%');
            })
            ->orderBy('nama_mhs', 'asc')
            ->limit(5)
            ->get();

        $response = [];
        foreach ($cari as $mhs) {
            $response[] = [
                'value' => $mhs->nim,
                'label' => $mhs->nama_mhs,
            ];
        }

        return response()->json($response);
    }

    public function getDataBuku(Request $request)
    {
        $search = $request->search;

        $buku = Buku::select('kode_buku', 'judul_buku', 'jumlah')
            ->when($search !== '' && $search !== null, function ($q) use ($search) {
                $q->where('judul_buku', 'like', '%' . $search . '%');
            })
            ->orderBy('judul_buku', 'asc')
            ->limit(5)
            ->get();

        $response = [];
        foreach ($buku as $item) {
            $response[] = [
                'value' => $item->kode_buku,
                'label' => $item->judul_buku,
                'jumlah' => $item->jumlah,
            ];
        }

        return response()->json($response);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|exists:mahasiswas,nim',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'pegawai_id' => 'required|integer',
            'kode_buku' => 'required|array|min:1',
            'kode_buku.*' => 'required|distinct',
            'jml_pinjam' => 'required|array|size:' . count($request->input('kode_buku', [])),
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

                if (!$buku) {
                    throw ValidationException::withMessages([
                        'kode_buku' => "Buku dengan kode {$kode} tidak ditemukan.",
                    ]);
                }

                if ($buku->jumlah < $qty) {
                    throw ValidationException::withMessages([
                        'jml_pinjam' => "Stok buku {$buku->judul_buku} tidak mencukupi (tersisa {$buku->jumlah}).",
                    ]);
                }

                $pinjam->detil()->attach($kode, [
                    'jml_pinjam' => $qty,
                    'status' => 1,
                ]);

                Buku::where('kode_buku', $kode)->decrement('jumlah', $qty);
            }
        });

        return redirect('/')->with('success', 'Peminjaman berhasil disimpan.');
    }
}
