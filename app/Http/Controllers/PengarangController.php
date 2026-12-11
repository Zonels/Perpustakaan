<?php

namespace App\Http\Controllers;

use App\Models\Pengarang;
use Illuminate\Http\Request;

class PengarangController extends Controller
{
    public function index()
    {
        $pengarang = Pengarang::all();
        return view('pengarang.index', ['post' => $pengarang]);
    }

    public function create()
    {
        return view('pengarang.tampil_data');
    }

    public function store(Request $request)
    {
        Pengarang::firstOrCreate(
            ['nama' => $request->nama],
            [
                'kebangsaan' => $request->kebangsaan,
                'biodata'    => $request->biodata,
            ]
        );

        return redirect('/pengarang');
    }

    public function edit($id)
    {
        $pengarang = Pengarang::findOrFail($id);
        return view('pengarang.edit', ['pengarang' => $pengarang]);
    }

    public function update(Request $request, $id)
    {
        Pengarang::where('id', $id)->update([
            'nama'       => $request->nama,
            'kebangsaan' => $request->kebangsaan,
            'biodata'    => $request->biodata,
        ]);

        return redirect('/pengarang');
    }

    public function destroy($id)
    {
        Pengarang::where('id', $id)->delete();
        return redirect('/pengarang');
    }
}