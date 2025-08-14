<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip', function (Blueprint $table) {
            $table->id();
            $table->string('no_arsip', 50); // Nomor rak/arsip
            $table->string('id_rak', 50);   // Nomor urut di rak
            $table->string('peg_nip', 30);  // NIP pegawai
            $table->string('peg_nama', 100); // Nama pegawai
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip');
    }
};
