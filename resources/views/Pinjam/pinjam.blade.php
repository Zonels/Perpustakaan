@extends('master.index')

@section('content')

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form class="user" action="/peminjaman/tambah" method="POST">
    <input type="hidden" name="_token" id="csrf" value="{{ csrf_token() }}">

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card bg-light text-black shadow">
                <div class="card-body">
                    Cari Mahasiswa
                    <input type="text" class="form-control form-control-user" id="carimhs"
                        placeholder="Cari Mahasiswa...." aria-label="Search">
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="card bg-light text-black shadow">
                <div class="card-body">
                    NIM
                    <input type="text" class="form-control form-control-user" id="nim" name="nim"
                        placeholder="Nim" value="" readonly>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    Status Peminjaman
                    <div class="text-white-50 small">Tepat Waktu/Tidak</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4" id="buku_form" style="display: none;">
        <div class="card-header py-3">
            <div class="row">
                <div class="col-lg-6">
                    <div class="form-group">
                        Cari Buku
                        <input type="text" class="form-control form-control-user" id="caribuku"
                            placeholder="Cari buku...." value="">
                    </div>
                    <div class="form-group">
                        Kode Buku
                        <input type="text" class="form-control form-control-user" id="kode_buku"
                            placeholder="Kode Buku" value="" readonly>
                    </div>
                    <div class="form-group">
                        Tanggal Pinjam
                        <input type="text" class="form-control form-control-user" id="tanggal_pinjam"
                            name="tanggal_pinjam" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="form-group">
                        Pegawai
                        <input type="text" class="form-control form-control-user" id="pegawai_id"
                            name="pegawai_id" value="{{ auth()->id() ?? 1 }}" readonly>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-group">
                        Jumlah Peminjaman
                        <input type="number" min="1" class="form-control form-control-user" id="jumlah_pinjam"
                            placeholder="Jumlah dipinjam" value="">
                    </div>
                    <div class="form-group">
                        Stok
                        <input type="text" class="form-control form-control-user" id="jumlah"
                            placeholder="Stok Buku" value="" readonly>
                    </div>
                    <div class="form-group">
                        Tanggal Kembali
                        <input type="text" class="form-control form-control-user" id="tanggal_kembali"
                            name="tanggal_kembali" value="{{ date('Y-m-d', strtotime('+6 day')) }}">
                    </div>
                </div>
            </div>

            <button type="button" class="btn btn-info" id="tambah_tabel">
                Tambah Keranjang
            </button>
        </div>

        <table id="tabelPinjam" class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Buku</th>
                    <th>Kode Buku</th>
                    <th>Stok Buku</th>
                    <th>Jumlah dipinjam</th>
                    <th>Sisa</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="template"></tbody>
        </table>

        <div class="card-body">
            <button type="submit" class="btn btn-info">
                Pinjam
            </button>
        </div>
    </div>
</form>

@push('page-script')
<script type="text/javascript">
    $(document).ready(function() {
        function readonlyInput(name, value) {
            return $('<input>', {
                type: 'text',
                class: 'form-control form-control-user',
                name: name,
                readonly: true
            }).val(value);
        }

        function renumberRows() {
            $('#template tr').each(function(i) {
                $(this).find('input[name="nomor[]"]').val(i + 1);
            });
        }

        $("#carimhs").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "{{ route('peminjam.cari') }}",
                    type: 'post',
                    dataType: "json",
                    data: {
                        _token: $("#csrf").val(),
                        search: request.term
                    },
                    success: response
                });
            },
            select: function(event, ui) {
                $('#carimhs').val(ui.item.label);
                $('#nim').val(ui.item.value);
                $('#buku_form').show();
                return false;
            }
        });

        $("#caribuku").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "{{ route('peminjam.buku') }}",
                    type: 'post',
                    dataType: "json",
                    data: {
                        _token: $("#csrf").val(),
                        search: request.term
                    },
                    success: response
                });
            },
            select: function(event, ui) {
                $('#caribuku').val(ui.item.label);
                $('#kode_buku').val(ui.item.value);
                $('#jumlah').val(ui.item.jumlah);
                return false;
            }
        });

        $('#tambah_tabel').click(function() {
            let buku = $("#caribuku").val();
            let kode_buku = $("#kode_buku").val();
            let stok = parseInt($("#jumlah").val(), 10);
            let jml_pinjam = parseInt($("#jumlah_pinjam").val(), 10);

            if (kode_buku === '' || isNaN(jml_pinjam) || jml_pinjam <= 0) {
                alert('Pilih buku dari daftar dan isi jumlah peminjaman terlebih dahulu!');
                return;
            }

            let sudahAda = $('#template input[name="kode_buku[]"]').filter(function() {
                return $(this).val() === kode_buku;
            }).length > 0;

            if (sudahAda) {
                alert('Buku ini sudah ada di keranjang!');
                return;
            }

            if (jml_pinjam > stok) {
                alert('Jumlah peminjaman melebihi stok buku yang tersedia!');
                return;
            }

            let rowNum = $('#template tr').length + 1;
            let sisa = stok - jml_pinjam;

            let $tr = $('<tr>').append(
                $('<td>').append(readonlyInput('nomor[]', rowNum)),
                $('<td>').append(readonlyInput('nama_buku[]', buku)),
                $('<td>').append(readonlyInput('kode_buku[]', kode_buku)),
                $('<td>').append(readonlyInput('stok_buku[]', stok)),
                $('<td>').append(readonlyInput('jml_pinjam[]', jml_pinjam)),
                $('<td>').append(readonlyInput('sisa[]', sisa)),
                $('<td>').append(readonlyInput('status[]', 1)),
                $('<td>').append(
                    $('<button>', {
                        type: 'button',
                        class: 'btn btn-danger btn-sm hapus-baris',
                        text: 'Hapus'
                    })
                )
            );

            $('#template').append($tr);
            $("#kode_buku, #caribuku, #jumlah_pinjam, #jumlah").val("");
        });

        $('#template').on('click', '.hapus-baris', function() {
            $(this).closest('tr').remove();
            renumberRows();
        });

        $('form.user').on('submit', function(e) {
            if ($('#nim').val() === '') {
                e.preventDefault();
                alert('Pilih mahasiswa terlebih dahulu!');
                return;
            }
            if ($('#template tr').length === 0) {
                e.preventDefault();
                alert('Tambahkan minimal 1 buku ke keranjang!');
            }
        });
    });
</script>
@endpush
@endsection