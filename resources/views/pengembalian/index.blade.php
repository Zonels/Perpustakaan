@extends('master.index')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Pengembalian Buku (Transaksi Aktif)</h6>
            <a href="/" class="btn btn-secondary btn-sm">Dashboard</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Tanggal Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Status Waktu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peminjaman as $item)
                            @php
                                $batas = \Carbon\Carbon::parse($item->tanggal_kembali)->startOfDay();
                                $hariIni = now()->startOfDay();
                                $telat = $hariIni->gt($batas) ? $batas->diffInDays($hariIni) : 0;
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nim }}</td>
                                <td>{{ $item->nama_mhs ?? '-' }}</td>
                                <td>{{ $item->tanggal_pinjam }}</td>
                                <td>{{ $item->tanggal_kembali }}</td>
                                <td>
                                    @if ($telat > 0)
                                        <span class="badge badge-danger">Terlambat {{ $telat }} hari</span>
                                    @else
                                        <span class="badge badge-success">Tepat Waktu</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="/pengembalian/{{ $item->getKey() }}" class="btn btn-info btn-sm">
                                        Detail
                                    </a>
                                    <form action="/pengembalian/{{ $item->getKey() }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Kembalikan semua buku pada transaksi ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">
                                            Kembalikan Semua
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada peminjaman aktif yang perlu dikembalikan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection