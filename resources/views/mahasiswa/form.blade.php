@extends('master.index')

@section('content')
<form action="/mhs/tambah/proses" method="GET">
    <div class="form-group">
        <label>NIM</label>
        <input type="text" class="form-control" name="nim" placeholder="Masukkan NIM">
    </div>
    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control" name="nama_mhs" placeholder="Masukkan Nama">
    </div>
    <div class="form-group">
        <label>Tempat Lahir</label>
        <input type="text" class="form-control" name="tempat_lahir" placeholder="Masukkan Tempat Lahir">
    </div>
    <div class="form-group">
        <label>Tanggal Lahir</label>
        <input type="date" class="form-control" name="tgl_lahir">
    </div>
    <div class="form-group">
        <label>Program Studi</label>
        <select name="prodi_id" class="form-control">
            <option value="">-- Pilih Program Studi --</option>
            @foreach ($prodi as $item)
            <option value="{{ $item->kode_prodi }}">
                {{ $item->nama_prodi }} ({{ $item->singkatan }})
            </option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label>Tahun Masuk</label>
        <input type="text" class="form-control" name="th_masuk" placeholder="Masukkan Tahun Masuk">
    </div>

    <button type="submit" class="btn btn-primary">Tambah Data</button>
</form>
@endsection