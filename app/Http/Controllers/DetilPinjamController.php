<?php

namespace App\Http\Controllers;

use App\Models\Pinjam;
use Illuminate\Support\Facades\DB;

class DetilPinjamController extends Controller
{
    public function index()
    {
        $peminjaman = Pinjam::leftJoin('mahasiswas', 'mahasiswas.nim', '=', 'pinjams.nim')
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
}