<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Pinjam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    public function index()
    {
        $peminjaman = Pinjam::with('detil')
            ->leftJoin('mahasiswas', 'mahasiswas.nim', '=', 'pinjams.nim')
            ->select('pinjams.*', 'mahasiswas.nama_mhs')
            ->orderBy('pinjams.tanggal_kembali', 'asc')
            ->get()
            ->filter(fn ($pinjam) => $pinjam->detil->contains(fn ($b) => (int) $b->pivot->status === 1));

        return view('Pengembalian.index', compact('peminjaman'));
    }

    public function show($id)
    {
        $pinjam = Pinjam::with('detil')->findOrFail($id);
        $mahasiswa = DB::table('mahasiswas')->where('nim', $pinjam->nim)->first();

        return view('Pengembalian.show', compact('pinjam', 'mahasiswa'));
    }

    public function proses(Request $request, $id)
    {
        $kodeBuku = $request->input('kode_buku');
        $masihAdaPinjaman = false;

        $berhasil = DB::transaction(function () use ($id, $kodeBuku, &$masihAdaPinjaman) {
            $pinjam = Pinjam::with('detil')->lockForUpdate()->findOrFail($id);

            $targetBuku = $pinjam->detil->filter(function ($buku) use ($kodeBuku) {
                $belumKembali = (int) $buku->pivot->status === 1;
                return $kodeBuku ? ($belumKembali && $buku->kode_buku === $kodeBuku) : $belumKembali;
            });

            if ($targetBuku->isEmpty()) {
                return false;
            }

            foreach ($targetBuku as $buku) {
                $qty = (int) $buku->pivot->jml_pinjam;
                Buku::where('kode_buku', $buku->kode_buku)->lockForUpdate()->first();

                $pinjam->detil()->updateExistingPivot($buku->kode_buku, ['status' => 0]);
                Buku::where('kode_buku', $buku->kode_buku)->increment('jumlah', $qty);
            }

            $sisaAktif = $pinjam->detil->filter(fn ($b) => (int) $b->pivot->status === 1)->count() - $targetBuku->count();
            $masihAdaPinjaman = $sisaAktif > 0;

            return true;
        });

        if (!$berhasil) {
            return redirect('/pengembalian')->with('success', 'Buku tersebut sudah dikembalikan sebelumnya.');
        }

        if ($masihAdaPinjaman) {
            return redirect("/pengembalian/{$id}")->with('success', 'Buku berhasil dikembalikan dan stok diperbarui.');
        }

        return redirect('/pengembalian')->with('success', 'Semua buku pada transaksi ini berhasil dikembalikan.');
    }
}