@extends('master.index')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Peminjaman Buku</h6>
            <a href="/peminjaman" class="btn btn-primary btn-sm">+ Peminjaman Baru</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light text-center">
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Judul Buku</th>
                            <th>Jumlah</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <!-- <th>Aksi</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peminjaman as $item)
                            @php
                                $masihDipinjam = $item->detil->contains(fn($b) => (int) $b->pivot->status === 1);
                                $batas = \Carbon\Carbon::parse($item->tanggal_kembali)->startOfDay();
                                $hariIni = now()->startOfDay();
                                $telat = $hariIni->gt($batas) ? $batas->diffInDays($hariIni) : 0;
                            @endphp
                            <tr>
                                <td class="text-center align-middle">{{ $loop->iteration }}</td>
                                <td class="align-middle">{{ $item->nim }}</td>
                                <td class="align-middle">{{ $item->nama_mhs ?? '-' }}</td>
                                <td class="align-middle">
                                    {!! $item->detil->map(fn($b) => '- '. e($b->judul_buku))->implode('<br>') ?: '-' !!}</td>
                                <td class="text-center align-middle">
                                    {!! $item->detil->map(fn($b) => '- '. e($b->pivot->jml_pinjam))->implode('<br>') ?: '-' !!}</td>
                                <td class="text-center align-middle text-nowrap">{{ $item->tanggal_pinjam }}</td>
                                <td class="text-center align-middle text-nowrap">{{ $item->tanggal_kembali }}</td>
                                <td class="text-center align-middle text-nowrap">
                                    @if ($masihDipinjam)
                                        <span class="badge badge-warning">Dipinjam</span> -
                                        @if ($telat > 0)
                                            <span class="badge badge-danger">Terlambat {{ $telat }} hari</span>
                                        @else
                                            <span class="badge badge-success">Tepat Waktu</span>
                                        @endif
                                    @else
                                        <span class="badge badge-success">Dikembalikan</span>
                                    @endif
                                </td>
                                
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">Belum ada data peminjaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection