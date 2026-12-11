@extends('master.index')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Buku</h1>
    </div>

    <div class="col-xl-3 col-md-6 mb-4 pl-0">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <button type="button" class="btn btn-primary" id="muncul_modal_tambah">
                    Tambah Buku
                </button>
            </div>
        </div>
    </div>

    <!-- Tabel Data Buku -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Buku</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Kode Buku</th>
                            <th>Judul</th>
                            <th>Tahun Terbit</th>
                            <th>Jumlah</th>
                            <th>Pengarang</th>
                            <th>Penerbit ID</th>
                            <th>Kode Rak</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($buku as $b)
                        <tr>
                            <td>{{ $b->kode_buku }}</td>
                            <td>{{ $b->judul_buku }}</td>
                            <td>{{ $b->tahun_terbit }}</td>
                            <td>{{ $b->jumlah }}</td>
                            <td>{{ $b->nama }}</td>
                            <td>{{ $b->penerbit_id }}</td>
                            <td>{{ $b->rak_kode_rak }}</td>
                            <td>
                                <a href="javascript:void(0)" data-id="{{ $b->id }}" class="btn btn-success btn-sm editBuku">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="javascript:void(0)" data-id="{{ $b->id }}" class="btn btn-danger btn-sm deleteBuku">
                                    <i class="fas fa-trash"></i> Hapus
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

<!-- Modal Tambah & Edit Buku -->
<div class="modal fade" id="modalBuku" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formBuku" class="modal-content">
            @csrf
            <input type="hidden" name="id" id="buku_id" disabled>

            <div class="modal-header">
                <h4 class="modal-title" id="modalTitle">Tambah Buku</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="form-group">
                    <label>Kode Buku</label>
                    <input type="number" name="kode_buku" class="form-control" placeholder="Kode Buku">
                </div>
                <div class="form-group">
                    <label>Judul Buku</label>
                    <input type="text" name="judul_buku" class="form-control" placeholder="Judul Buku">
                </div>
                <div class="form-group">
                    <label>Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" class="form-control" placeholder="Tahun Terbit">
                </div>
                <div class="form-group">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" placeholder="Jumlah">
                </div>
                <div class="form-group">
                    <label>Pengarang</label>
                    <select name="pengarang_id" class="form-control">
                        <option value=""> Pengarang </option>
                        @foreach ($pengarangs as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->nama }} ({{ $item->kebangsaan }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Penerbit ID</label>
                    <input type="number" name="penerbit_id" class="form-control" placeholder="Penerbit ID">
                </div>
                <div class="form-group">
                    <label>Kode Rak</label>
                    <input type="number" name="rak_kode_rak" class="form-control" placeholder="Kode Rak">
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-block" id="btnSubmit">Simpan</button>
                <button type="button" class="btn btn-secondary btn-block" data-dismiss="modal">Batal</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('page-script')
<script type="text/javascript">
    $(document).ready(function() {
        const $modal = $('#modalBuku');
        const $form = $('#formBuku');
        const $id = $('#buku_id');

        // 1. Buka Modal Tambah Buku
        $('#muncul_modal_tambah').click(function() {
            $form[0].reset();
            $id.val('').prop('disabled', true);
            $('#modalTitle').text('Tambah Buku');
            $('#btnSubmit').removeClass('btn-success').addClass('btn-primary').text('Simpan');
            $modal.modal('show');
        });

        // 2. Ambil Data & Buka Modal Edit Buku
        $('body').on('click', '.editBuku', function() {
            $.get('/buku/edit/' + $(this).data('id'), function(res) {
                $form[0].reset();
                $id.prop('disabled', false);
                $.each(res.data, (key, val) => $form.find(`[name="${key}"]`).val(val));

                $('#modalTitle').text('Edit Buku');
                $('#btnSubmit').removeClass('btn-primary').addClass('btn-success').text('Update');
                $modal.modal('show');
            });
        });

        // 3. Simpan Data (Tambah / Update)
        $form.submit(function(e) {
            e.preventDefault();
            const kosong = $form.find('input:not([type=hidden]), select').filter((_, el) => !el.value.trim()).length;
            if (kosong) return alert('Lengkapi semua isian data!');

            const isEdit = Boolean($id.val());
            $.ajax({
                url: isEdit ? '/buku/update' : '/buku/tambah',
                type: 'POST',
                data: $form.serialize(),
                success: function() {
                    alert(isEdit ? 'Data buku berhasil diubah' : 'Data buku berhasil disimpan');
                    window.location = '/buku';
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON?.error;
                    if (errors) {
                        $.each(errors, (_, val) => alert(val));
                    } else {
                        alert(isEdit ? 'Gagal mengubah data' : 'Gagal menyimpan data');
                    }
                }
            });
        });

        // 4. Proses Hapus Data
        $('body').on('click', '.deleteBuku', function() {
            if (!confirm('Yakin ingin menghapus data buku ini?')) return;

            $.ajax({
                type: 'POST',
                url: '/buku/delete/' + $(this).data('id'),
                data: {
                    _token: '{{ csrf_token() }}',
                    _method: 'DELETE'
                },
                success: function() {
                    alert('Data buku berhasil dihapus');
                    window.location = '/buku';
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    alert('Gagal menghapus data! Cek console browser.');
                }
            });
        });
    });
</script>
@endpush