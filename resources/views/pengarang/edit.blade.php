@extends('master.index')

@section('content')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Pengarang</h1>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Pengarang</h6>
            </div>
            <div class="card-body">
                <form action="/pengarang/update/{{ $pengarang->id }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="nama">Nama Pengarang</label>
                        <input type="text" class="form-control" id="nama" name="nama"
                            value="{{ $pengarang->nama }}" placeholder="Masukkan nama pengarang" required>
                    </div>
                    <div class="form-group">
                        <label for="kebangsaan">Kebangsaan</label>
                        <input type="text" class="form-control" id="kebangsaan" name="kebangsaan"
                            value="{{ $pengarang->kebangsaan }}" placeholder="Masukkan kebangsaan">
                    </div>
                    <div class="form-group">
                        <label for="biodata">Biodata</label>
                        <textarea class="form-control" id="biodata" name="biodata" rows="3"
                            placeholder="Masukkan biodata">{{ $pengarang->biodata }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Update</button>
                    <a href="/pengarang" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
@endsection