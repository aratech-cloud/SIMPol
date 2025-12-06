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
    Schema::table('detail_periksa', function (Blueprint $table) {
        // Drop foreign key yang lama
        $table->dropForeign(['id_obat']);

        // Pastikan kolom 'id_obat' adalah unsignedBigInteger
        $table->unsignedBigInteger('id_obat')->nullable()->change();

        // Add foreign key constraint dengan onDelete('set null')
        $table->foreign('id_obat')->references('id')->on('obat')->onDelete('set null');
    });
}


public function down()
{
    Schema::table('detail_periksa', function (Blueprint $table) {
        // Rollback the changes
        $table->dropForeign(['id_obat']);
        $table->foreign('id_obat')->references('id')->on('obat');
    });
}

};
