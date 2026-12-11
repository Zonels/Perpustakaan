@extends('master.index')

@section('content')
<a href="/mhs/tambah" class="btn btn-primary mb-3">Tambah Data</a>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <div id="dataTable_wrapper" class="dataTables_wrapper dt-bootstrap4">
                <div class="row">
                    <div class="col-sm-12 col-md-6">
                        <div class="dataTables_length">
                            <label>Show
                                <select class="custom-select custom-select-sm form-control form-control-sm">
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select> entries
                            </label>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6">
                        <div class="dataTables_filter">
                            <label>Search:
                                <input type="search" class="form-control form-control-sm">
                            </label>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-12">
                        <table class="table table-bordered dataTable" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th class="sorting sorting_asc">NIM</th>
                                    <th class="sorting">Nama</th>
                                    <th class="sorting">Tempat Lahir</th>
                                    <th class="sorting">Tanggal Lahir</th>
                                    <th class="sorting">Program Studi</th>
                                    <th class="sorting">Tahun Masuk</th>
                                    <th class="sorting">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($mahasiswa as $mhs)
                                <tr>
                                    <td>{{ $mhs->nim }}</td>
                                    <td>{{ $mhs->nama_mhs }}</td>
                                    <td>{{ $mhs->tempat_lahir }}</td>
                                    <td>{{ $mhs->tgl_lahir }}</td>
                                    <td>{{ $mhs->singkatan }}</td>
                                    <td>{{ $mhs->th_masuk }}</td>
                                    <td>
                                        <a href="/mhs/edit/{{ $mhs->nim }}" class="btn btn-success btn-sm">EDIT</a>
                                        <a href="/mhs/delete/{{ $mhs->nim }}" class="btn btn-danger btn-sm">DELETE</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-12 col-md-5">
                        <div class="dataTables_info">
                            Showing 1 to {{ count($mahasiswa) }} of {{ count($mahasiswa) }} entries
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-7">
                        <div class="dataTables_paginate paging_simple_numbers">
                            <ul class="pagination">
                                <li class="paginate_button page-item previous disabled"><a href="#" class="page-link">Previous</a></li>
                                <li class="paginate_button page-item active"><a href="#" class="page-link">1</a></li>
                                <li class="paginate_button page-item next disabled"><a href="#" class="page-link">Next</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection