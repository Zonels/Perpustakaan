@extends('master.index')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form class="user" action="{{ route('kembali.tambah') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card bg-light text-black shadow">
                    <div class="card-body">
                        <label for="carimhs">Cari Mahasiswa</label>
                        <input type="text" class="form-control form-control-user" id="carimhs" name="carimhs" placeholder="Cari Mahasiswa....">
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-4">
                <div class="card bg-light text-black shadow">
                    <div class="card-body">
                        <label for="nim">NIM</label>
                        <input type="text" class="form-control form-control-user" id="nim" name="nim" placeholder="NIM" readonly>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-4">
                <div class="card bg-success text-white shadow mb-3" id="status_card">
                    <div class="card-body">
                        Status Peminjaman
                        <div class="text-white-50 small" id="status_text">Tepat Waktu/Tidak</div>
                    </div>
                </div>
                <button type="button" class="btn btn-success" id="tambah">
                    Tampil Peminjaman
                </button>
            </div>
        </div>

        <div class="card shadow mb-4" id="buku_form">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tabelPinjam" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Nomor</th>
                                <th>ID</th>
                                <th>Kode Buku</th>
                                <th>Nama Buku</th>
                                <th>Jumlah dipinjam</th>
                                <th>Tanggal Pinjam</th>
                                <th>Terlambat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="template"></tbody>
                    </table>
                </div>

                <button type="submit" class="btn btn-success mt-2">
                    Kembalikan
                </button>
            </div>
        </div>
    </form>
@endsection

@push('page-script')
<script>
$(function () {
    const csrfToken = $('input[name="_token"]').val();

    if ($.fn.autocomplete) {
        $('#carimhs').autocomplete({
            source: function (request, response) {
                $.post("{{ route('peminjam.cari') }}", {
                    _token: csrfToken,
                    search: request.term
                }, response, 'json');
            },
            select: function (event, ui) {
                $('#carimhs').val(ui.item.label);
                $('#nim').val(ui.item.value);
                return false;
            }
        });
    }

    $('#tambah').on('click', function () {
        const nim = $('#nim').val().trim();
        if (!nim) return alert('Isi atau pilih NIM mahasiswa terlebih dahulu.');

        $.getJSON("{{ url('/kembali') }}/" + encodeURIComponent(nim))
            .done(function (data) {
                const tbody = $('#template').empty();
                let adaTerlambat = false;
                const hariIni = new Date().setHours(0, 0, 0, 0);

                if (!data.length) {
                    tbody.append('<tr><td colspan="8" class="text-center">Tidak ada peminjaman aktif.</td></tr>');
                    $('#status_card').removeClass('bg-danger').addClass('bg-success');
                    $('#status_text').text('Tidak ada pinjaman');
                    return;
                }

                data.forEach(function (item, idx) {
                    const no = idx + 1;
                    const telatHari = item.tanggal_kembali
                        ? Math.max(0, Math.floor((hariIni - new Date(item.tanggal_kembali).setHours(0, 0, 0, 0)) / 86400000))
                        : 0;

                    if (telatHari > 0) adaTerlambat = true;

                    tbody.append(`
                        <tr>
                            <td>${no}</td>
                            <td>
                                ${item.pinjam_id}
                                <input type="hidden" name="pinjam_id[]" value="${item.pinjam_id}">
                                <input type="hidden" name="kode_buku[]" value="${item.kode_buku}">
                            </td>
                            <td>${item.kode_buku}</td>
                            <td>${item.judul_buku}</td>
                            <td>${item.jml_pinjam}</td>
                            <td>${item.tanggal_pinjam}</td>
                            <td>${telatHari > 0 ? telatHari + ' hari' : 'Tidak'}</td>
                            <td><input type="checkbox" name="kembali[]" value="${no}"></td>
                        </tr>
                    `);
                });

                $('#status_card').toggleClass('bg-danger', adaTerlambat).toggleClass('bg-success', !adaTerlambat);
                $('#status_text').text(adaTerlambat ? 'Terlambat' : 'Tepat Waktu');
            })
            .fail(function (xhr) {
                alert('Gagal memuat data (' + xhr.status + ').');
            });
    });
});
</script>
@endpush