<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BukuController extends Controller
{
    public function index()
    {
        $buku = DB::table('bukus')
            ->join('pengarangs', 'bukus.pengarang_id', '=', 'pengarangs.id')
            ->select('bukus.*', 'pengarangs.nama')
            ->get();
            

        $pengarangs = DB::table('pengarangs')->get(); // Query dipindahkan ke sini

        return view('buku.buku', [
            'buku' => $buku,
            'pengarangs' => $pengarangs
        ]);
    }

    public function store(Request $request)
    {
        $message = [
            'kode_buku.required'    => 'Kode Buku wajib diisi',
            'kode_buku.unique'      => 'Kode Buku sudah ada',
            'judul_buku.required'   => 'Judul Buku wajib diisi',
            'tahun_terbit.required' => 'Tahun Terbit wajib diisi',
            'jumlah.required'       => 'Jumlah wajib diisi',
            'pengarang_id.required' => 'Pengarang ID wajib diisi',
            'penerbit_id.required'  => 'Penerbit ID wajib diisi',
            'rak_kode_rak.required' => 'Kode Rak wajib diisi',
        ];

        if ($request->ajax()) {
            $validator = Validator::make($request->all(), [
                'kode_buku'    => 'required|integer|unique:bukus,kode_buku',
                'judul_buku'   => 'required|string',
                'tahun_terbit' => 'required|integer',
                'jumlah'       => 'required|integer',
                'pengarang_id' => 'required|integer',
                'penerbit_id'  => 'required|integer',
                'rak_kode_rak' => 'required|integer',
            ], $message);

            if ($validator->passes()) {
                DB::table('bukus')->insert([
                    'kode_buku'    => $request->kode_buku,
                    'judul_buku'        => $request->judul_buku,
                    'tahun_terbit' => $request->tahun_terbit,
                    'jumlah'       => $request->jumlah,
                    'pengarang_id' => $request->pengarang_id,
                    'penerbit_id'  => $request->penerbit_id,
                    'rak_kode_rak' => $request->rak_kode_rak,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
                return response()->json(['success' => 'Data buku berhasil ditambahkan.']);
            } else {
                return response()->json(['error' => $validator->errors()->all()], 422);
            }
        }
    }

    public function edit($id)
    {
        $buku = DB::table('bukus')->where('id', $id)->first();
        return response()->json(['data' => $buku]);
    }

    public function update(Request $request)
    {
        try {
            $ubah = DB::table('bukus')->where('id', $request->id)->update([
                'kode_buku'    => $request->kode_buku,
                'judul_buku'   => $request->judul_buku,
                'tahun_terbit' => $request->tahun_terbit,
                'jumlah'       => $request->jumlah,
                'pengarang_id' => $request->pengarang_id,
                'penerbit_id'  => $request->penerbit_id,
                'rak_kode_rak' => $request->rak_kode_rak,
                'updated_at'   => now(),
            ]);
            return response()->json(['data' => $ubah], 200);
        } catch (Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy($id)
    {
        $hapus = DB::table('bukus')->where('id', $id)->delete();
        return response()->json(['data' => $hapus]);
    }
}
