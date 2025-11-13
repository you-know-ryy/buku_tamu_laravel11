<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->string('nama_pendamping')->nullable()->after('status');
            $table->integer('jumlah_keluar')->nullable()->after('nama_pendamping');
            $table->text('catatan_keluar')->nullable()->after('jumlah_keluar');
            $table->timestamp('waktu_keluar')->nullable()->after('catatan_keluar');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['nama_pendamping', 'jumlah_keluar', 'catatan_keluar', 'waktu_keluar']);
        });
    }
};
