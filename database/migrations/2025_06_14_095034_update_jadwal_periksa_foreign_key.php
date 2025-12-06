<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('jadwal_periksa', function (Blueprint $table) {
        // Hapus foreign key lama
        $table->dropForeign(['id_dokter']);
        
        // Tambahkan yang baru dengan cascade delete
        $table->foreign('id_dokter')
              ->references('id')
              ->on('dokter')
              ->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('jadwal_periksa', function (Blueprint $table) {
        $table->dropForeign(['id_dokter']);
        $table->foreign('id_dokter')
              ->references('id')
              ->on('dokter');
    });
}
};
