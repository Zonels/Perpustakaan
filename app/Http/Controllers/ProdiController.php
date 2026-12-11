<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ProdiController extends Controller
{
    public function index()
    {
        $prodi = DB::table('prodis')->get();
        return view('prodi.prodi', ['prodi' => $prodi]);
    }

    public function store(Request $request)
    {
        // tambah data
        $message = [
            'kode_prodi.unique' => 'Kode Prodi Sudah ada',
            'nama_prodi.unique' => 'Nama Prodi Sudah Ada',
            'singkatan.unique'  => 'Singkatan Prodi Sudah Ada',
        ];

        if ($request->ajax()) {
            $validator = Validator::make($request->all(), [
                'kode_prodi' => 'required|unique:prodis',
                'nama_prodi' => 'required|unique:prodis',
                'singkatan'  => 'required|unique:prodis',
            ], $message);

            if ($validator->passes()) {
                DB::table('prodis')->insert([
                    'kode_prodi' => $request->kode_prodi,
                    'nama_prodi' => $request->nama_prodi,
                    'singkatan'  => $request->singkatan,
                ]);
                return response()->json(['success' => 'Added new records.']);
            } else {
                return response()->json(['error' => $validator->errors()->all()], 422);
            }
        }
    }

    public function edit($id)
    {
        $prodi = DB::table('prodis')->where('kode_prodi', $id)->first();
        return response()->json(['data' => $prodi]);
    }

    public function update(Request $request)
    {
        try {
            $ubah = DB::table('prodis')->where('kode_prodi', $request->kode_prodi)->update([
                'nama_prodi' => $request->nama_prodi,
                'singkatan'  => $request->singkatan,
            ]);
            return response()->json(['data' => $ubah], 200);
        } catch (Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy($id)
    {
        $hapus = DB::table('prodis')->where('kode_prodi', $id)->delete();
        return response()->json(['data' => $hapus]);
    }
}



