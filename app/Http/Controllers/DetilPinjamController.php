<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Pinjam;
use Illuminate\Support\Facades\DB;

class DetilPinjamController extends Controller
{
    public function index()
    {
        $peminjaman = Pinjam::with('detil')
            ->leftJoin('mahasiswas', 'mahasiswas.nim', '=', 'pinjams.nim')
            ->select('pinjams.*', 'mahasiswas.nama_mhs')
            ->orderByDesc('pinjams.tanggal_pinjam')
            ->get();

        return view('DetilPinjam.index', compact('peminjaman'));
    }

    public function show($id)
    {
        $pinjam = Pinjam::with('detil')->findOrFail($id);
        $mahasiswa = DB::table('mahasiswas')->where('nim', $pinjam->nim)->first();

        return view('DetilPinjam.detil', compact('pinjam', 'mahasiswa'));
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $pinjam = Pinjam::with('detil')->lockForUpdate()->findOrFail($id);

            foreach ($pinjam->detil as $buku) {
                if ((int) $buku->pivot->status === 1) {
                    Buku::where('kode_buku', $buku->kode_buku)
                        ->increment('jumlah', (int) $buku->pivot->jml_pinjam);
                }
            }

            $pinjam->detil()->detach();
            $pinjam->delete();
        });

        return redirect('/daftar-peminjaman')->with('success', 'Data peminjaman berhasil dihapus.');
    }
}