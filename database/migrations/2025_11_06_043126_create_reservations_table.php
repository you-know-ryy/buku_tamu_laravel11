<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('nama_personal');
            $table->string('perusahaan_terkait');
            $table->string('nomor_telepon');
            $table->string('email');
            $table->integer('jumlah_personal_kunjungan');
            $table->date('tanggal_kunjungan');
            $table->time('waktu_kunjungan');
            $table->string('foto_personal'); // untuk simpan path foto
            $table->string('status')->default('menunggu persetujuan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
