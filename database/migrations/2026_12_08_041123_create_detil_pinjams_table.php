<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detil_pinjams', function (Blueprint $table) {
            $table->id();
            $table->integer('pinjam_id');
            $table->integer('kode_buku');
            $table->integer('jml_pinjam');
            $table->integer('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detil_pinjams');
    }
};