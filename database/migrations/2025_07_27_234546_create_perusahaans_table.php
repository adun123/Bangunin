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
        Schema::create('perusahaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nama_pt');
            $table->string('bidang_jasa');
            $table->string('lokasi');
            $table->year('tahun_berdiri');
            $table->text('deskripsi')->nullable();
            $table->string('mengapa_memilih_kami')->nullable();
            $table->float('rating')->default(0); // dummy front end
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perusahaans');
    }
};
