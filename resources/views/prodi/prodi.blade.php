@extends('master.index')

@section('content')
<!-- Begin Page Content -->
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Program Studi</h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-download fa-sm text-white-50"></i> Generate Report
        </a>
    </div>

    <div class="col-xl-3 col-md-6 mb-4 pl-0">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <!-- Button trigger modal tambah -->
                <button type="button" class="btn btn-primary" id="muncul_modal">
                    Tambah Prodi
                </button>
            </div>
        </div>
    </div>

    <!-- Token CSRF untuk semua proses AJAX -->
    <input type="hidden" name="_token" id="csrf" value="{{ Session::token() }}">

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Prodi</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Kode Prodi</th>
                            <th>Nama Prodi</th>
                            <th>Singkatan</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($prodi as $p)
                        <tr>
                            <td>{{ $p->kode_prodi }}</td>
                            <td>{{ $p->nama_prodi }}</td>
                            <td>{{ $p->singkatan }}</td>
                            <td>
                                <a href="javascript:void(0)" data-id="{{ $p->kode_prodi }}"
                                    class="btn btn-success btn-sm editCustomer">
                                    <span class="icon text-white-50"><i class="fas fa-check"></i></span>
                                    <span class="text">Edit</span>
                                </a>

                                <a href="javascript:void(0)" data-id="{{ $p->kode_prodi }}"
                                    class="btn btn-warning btn-sm deleteCustomer">
                                    <span class="icon text-white-50">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </span>
                                    <span class="text">Hapus</span>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->

<!-- 1. Modal Khusus Tambah Prodi -->
<div class="modal fade" id="modalTambahProdi" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Prodi</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="col-sm-12">
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" id="tambah_kode_prodi"
                            placeholder="Kode Prodi">
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" id="tambah_nama_prodi"
                            placeholder="Nama Prodi">
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" id="tambah_singkatan"
                            placeholder="Singkatan">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary btn-user btn-block" id="simpan_prodi">Save</button>
                <button type="button" class="btn btn-google btn-user btn-block" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- 2. Modal Khusus Edit Prodi -->
<div class="modal fade" id="modalEditProdi" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Prodi</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="col-sm-12">
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" id="edit_kode_prodi"
                            placeholder="Kode Prodi" disabled>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" id="edit_nama_prodi"
                            placeholder="Nama Prodi">
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" id="edit_singkatan"
                            placeholder="Singkatan">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success btn-user btn-block" id="update_prodi">Update</button>
                <button type="button" class="btn btn-google btn-user btn-block" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('page-script')
<script type="text/javascript">
    $(document).ready(function() {
        // 1. Munculkan modal tambah
        $('#muncul_modal').click(function() {
            $('#tambah_kode_prodi').val("");
            $('#tambah_nama_prodi').val("");
            $('#tambah_singkatan').val("");
            $('#modalTambahProdi').modal('show');
        });

        // 2. Proses simpan data baru (Tambah)
        $('#simpan_prodi').click(function() {
            let kode_prodi = $('#tambah_kode_prodi').val();
            let nama_prodi = $('#tambah_nama_prodi').val();
            let singkatan  = $('#tambah_singkatan').val();

            if (kode_prodi != "" && nama_prodi != "" && singkatan != "") {
                $.ajax({
                    url: "/prodi/tambah",
                    type: "POST",
                    data: {
                        _token: $("#csrf").val(),
                        kode_prodi: kode_prodi,
                        nama_prodi: nama_prodi,
                        singkatan: singkatan,
                    },
                    success: function(data) {
                        if (data) {
                            alert('Sukses');
                            window.location = "/prodi";
                        }
                    },
                    error: function(response) {
                        let data = response.responseJSON.error;
                        $.each(data, function(key, value) {
                            alert(value);
                        });
                    }
                });
            } else {
                alert('Lengkapi isian data !');
            }
        });

        // 3. Tampilkan data ke modal edit
        $('body').on('click', '.editCustomer', function() {
            var id = $(this).data('id');

            $.ajax({
                url: "/edit/" + id,
                type: "GET",
                dataType: 'json',
                success: function(data) {
                    $('#edit_kode_prodi').val(data.data.kode_prodi);
                    $('#edit_nama_prodi').val(data.data.nama_prodi);
                    $('#edit_singkatan').val(data.data.singkatan);
                    $('#modalEditProdi').modal('show');
                }
            });
        });

        // 4. Proses simpan perubahan (Update)
        $('#update_prodi').click(function() {
            let kode_prodi = $('#edit_kode_prodi').val();
            let nama_prodi = $('#edit_nama_prodi').val();
            let singkatan  = $('#edit_singkatan').val();

            if (kode_prodi != "" && nama_prodi != "" && singkatan != "") {
                $.ajax({
                    url: "/prodi/edit-prodi",
                    type: "POST",
                    data: {
                        _token: $("#csrf").val(),
                        kode_prodi: kode_prodi,
                        nama_prodi: nama_prodi,
                        singkatan: singkatan,
                    },
                    success: function(data) {
                        if (data) {
                            alert('Sukses');
                            window.location = "/prodi";
                        }
                    },
                    error: function(response) {
                        alert('Gagal mengubah data !');
                    }
                });
            } else {
                alert('Lengkapi isian data !');
            }
        });

        // 5. Proses delete
        $('body').on('click', '.deleteCustomer', function() {
            var id = $(this).data('id');

            if (confirm("Yakin Mau di hapus !")) {
                $.ajax({
                    type: "DELETE",
                    url: "/delete/" + id,
                    data: {
                        _token: $("#csrf").val(),
                    },
                    success: function(data) {
                        alert('Data berhasil dihapus');
                        window.location = "/prodi";
                    },
                    error: function(data) {
                        console.log('Error:', data);
                    }
                });
            }
        });
    });
</script>
@endpush