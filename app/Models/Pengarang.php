<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengarang extends Model
{
    protected $table = 'pengarangs';

    public function bukus()
    {
        return $this->hasMany(Buku::class, 'pengarang_id', 'id');
    }
}