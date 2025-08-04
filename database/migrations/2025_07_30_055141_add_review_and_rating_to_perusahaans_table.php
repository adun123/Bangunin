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
    Schema::table('perusahaans', function (Blueprint $table) {
        $table->text('ulasan')->nullable();
        $table->unsignedTinyInteger('penilaian')->nullable(); // 1-5 bintang
    });
}

public function down()
{
    Schema::table('perusahaans', function (Blueprint $table) {
        $table->dropColumn(['ulasan', 'penilaian']);
    });
}

};
