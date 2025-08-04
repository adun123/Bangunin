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
    Schema::table('portofolio_penyedia', function (Blueprint $table) {
        $table->date('tanggal_mulai')->nullable();
        $table->date('tanggal_selesai')->nullable();
        $table->string('foto_utama')->nullable(); // nama file saja
    });
}

public function down()
{
    Schema::table('portofolio_penyedia', function (Blueprint $table) {
        $table->dropColumn(['tanggal_mulai', 'tanggal_selesai', 'foto_utama']);
    });
}

};
