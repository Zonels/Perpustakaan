@extends('master.index')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Detail Peminjaman #{{ $pinjam->getKey() }}</h6>
            <a href="/daftar-peminjaman" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p class="mb-1"><strong>NIM:</strong> {{ $pinjam->nim }}</p>
                    <p class="mb-1"><strong>Nama Mahasiswa:</strong> {{ $mahasiswa->nama_mhs ?? '-' }}</p>
                    <p class="mb-1"><strong>ID Pegawai:</strong> {{ $pinjam->pegawai_id }}</p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1"><strong>Tanggal Pinjam:</strong> {{ $pinjam->tanggal_pinjam }}</p>
                    <p class="mb-1"><strong>Tanggal Kembali:</strong> {{ $pinjam->tanggal_kembali }}</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Buku</th>
                            <th>Judul Buku</th>
                            <th>Jumlah Dipinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pinjam->detil as $buku)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $buku->kode_buku }}</td>
                                <td>{{ $buku->judul_buku }}</td>
                                <td>{{ $buku->pivot->jml_pinjam }}</td>
                                <td>
                                    @if ((int) $buku->pivot->status === 1)
                                        <span class="badge badge-warning">Dipinjam</span>
                                    @else
                                        <span class="badge badge-success">Dikembalikan</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada buku pada transaksi ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection