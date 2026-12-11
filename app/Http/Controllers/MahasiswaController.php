<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    public function index()
    {
        $arrMhs = DB::table('mahasiswas')
            ->join('prodis', 'mahasiswas.prodi_id', '=', 'prodis.kode_prodi')
            ->get();
        return view('mahasiswa.tambah', ['mahasiswa' => $arrMhs]);
    }

    public function munculformtambah()
    {
        $prodi = DB::table('prodis')->get();
        return view('mahasiswa.form',['prodi' => $prodi]); // sesuaikan dengan nama file view form kamu
    }

    public function store(Request $request)
    {
        DB::table('mahasiswas')->insert([
            'nim'          => $request->nim,
            'nama_mhs'     => $request->nama_mhs,
            'tempat_lahir' => $request->tempat_lahir,
            'tgl_lahir'    => $request->tgl_lahir,
            'prodi_id'     => $request->prodi_id,
            'th_masuk'     => $request->th_masuk,
        ]);

        return  redirect('/mhs');
    }

    public function edit($id)
    {
        //ini untuk edit
        $prodi = DB::table('prodis')->get();
        
        $mhs = DB::table('mahasiswas')
        
        ->join('prodis', 'mahasiswas.prodi_id', '=', 'prodis.kode_prodi')
        ->where('nim', $id)->get();
        return view('mahasiswa.edit', ['mahasiswa' => $mhs, 'prodi' => $prodi]);
    }

    public function update(Request $request, $id)
    {
        //untuk update
        DB::table('mahasiswas')->where('nim', $id)->update([
            'nama_mhs' => $request->nama_mhs,
            'tempat_lahir' => $request->tempat_lahir,
            'tgl_lahir' => $request->tgl_lahir,
            'prodi_id' => $request->prodi_id,
            'th_masuk' => $request->th_masuk
        ]);
        return \redirect('/mhs');
    }

    public function destroy($id)
    {
        //hapus
        DB::table('mahasiswas')->where('nim', $id)->delete();
        return redirect('/mhs');
    }
}
