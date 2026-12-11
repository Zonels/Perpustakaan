<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswas';
    protected $primaryKey = 'nim';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nim',
        'nama_mhs',
        'tempat_lahir',
        'tgl_lahir',
        'prodi_id',
        'th_masuk',
    ];

    public function pinjams()
    {
        return $this->hasMany(Pinjam::class, 'nim', 'nim');
    }
}