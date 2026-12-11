<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pinjam extends Model
{
    use HasFactory;

    protected $table = 'pinjams';

    protected $fillable = [
        'nim',
        'tanggal_pinjam',
        'tanggal_kembali',
        'pegawai_id',
    ];

    // Relasi Many-to-Many ke tabel bukus melalui pivot detil_pinjams
    public function detil()
    {
        return $this->belongsToMany(Buku::class, 'detil_pinjams', 'pinjam_id', 'kode_buku')
                    ->withPivot('jml_pinjam', 'status');
    }

    // Relasi Belongs-To ke tabel mahasiswas
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }
}