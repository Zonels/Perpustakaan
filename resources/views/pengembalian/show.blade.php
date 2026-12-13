@extends('master.index')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @php
        $batas = \Carbon\Carbon::parse($pinjam->tanggal_kembali)->startOfDay();
        $hariIni = now()->startOfDay();
        $telat = $hariIni->gt($batas) ? $batas->diffInDays($hariIni) : 0;
        $adaBelumKembali = $pinjam->detil->contains(fn($b) => (int) $b->pivot->status === 1);
    @endphp

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Proses Pengembalian #{{ $pinjam->getKey() }}</h6>
            <div>
                @if ($adaBelumKembali)
                    <form action="/pengembalian/{{ $pinjam->getKey() }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Kembalikan semua buku yang tersisa?')">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">Kembalikan Semua</button>
                    </form>
                @endif
                <a href="/pengembalian" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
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
                    <p class="mb-1"><strong>Batas Kembali:</strong> {{ $pinjam->tanggal_kembali }}</p>
                    <p class="mb-1">
                        <strong>Status Waktu:</strong>
                        @if ($telat > 0)
                            <span class="badge badge-danger">Terlambat {{ $telat }} hari</span>
                        @else
                            <span class="badge badge-success">Tepat Waktu</span>
                        @endif
                    </p>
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
                            <th>Aksi</th>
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
                                <td>
                                    @if ((int) $buku->pivot->status === 1)
                                        <form action="/pengembalian/{{ $pinjam->getKey() }}" method="POST"
                                            onsubmit="return confirm('Kembalikan buku {{ $buku->judul_buku }}?')">
                                            @csrf
                                            <input type="hidden" name="kode_buku" value="{{ $buku->kode_buku }}">
                                            <button type="submit" class="btn btn-primary btn-sm">Kembalikan</button>
                                        </form>
                                    @else
                                        <span class="text-muted small">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data buku.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection