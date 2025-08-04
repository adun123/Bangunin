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
        Schema::create('proyek', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id'); // User yang ajukan proyek
            $table->unsignedBigInteger('penyedia_id'); // User penyedia jasa
            $table->string('nomor_kontrak')->unique(); // Format: 101/KNTRK/II/2024
            $table->string('bidang_jasa');
            $table->string('judul_proyek');
            $table->string('lokasi');
            $table->integer('durasi')->comment('Dalam bulan');
            $table->text('deskripsi')->nullable();
            $table->text('rincian_material')->nullable();
            $table->decimal('nilai_kontrak', 15, 2)->default(0);
            $table->enum('status', ['pending', 'accepted', 'rejected', 'berjalan', 'selesai'])->default('pending');
            $table->timestamps();

            // Relasi ke tabel users
            $table->foreign('customer_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('penyedia_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyek');
    }
};
