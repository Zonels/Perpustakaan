@extends('master.index')

@section('content')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Data Pengarang</h1>
        </div>

        <!-- Tombol ke Halaman Form Tambah -->
        <div class="col-xl-3 col-md-6 mb-4 pl-0">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <a href="/pengarang/tambah" class="btn btn-primary">
                        Tambah Pengarang
                    </a>
                </div>
            </div>
        </div>

        <!-- Tabel Data Pengarang -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Pengarang</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Kebangsaan</th>
                                <th>Biodata</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($post as $p)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $p->nama }}</td>
                                    <td>{{ $p->kebangsaan }}</td>
                                    <td>{{ $p->biodata }}</td>
                                    <td>
                                        <a href="/pengarang/edit/{{ $p->id }}" class="btn btn-success btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="/pengarang/delete/{{ $p->id }}" method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('Yakin ingin menghapus data pengarang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection