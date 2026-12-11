<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'bukus';
    protected $primaryKey = 'kode_buku';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_buku',
        'judul',
        'jumlah',
    ];

    // Relasi balik Many-to-Many ke tabel pinjams
    public function pinjam()
    {
        return $this->belongsToMany(Pinjam::class, 'detil_pinjams', 'kode_buku', 'pinjam_id')
                    ->withPivot('jml_pinjam', 'status');
    }
}