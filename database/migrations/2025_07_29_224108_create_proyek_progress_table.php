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
    Schema::create('proyek_progress', function (Blueprint $table) {
        $table->id();
        $table->foreignId('proyek_id')->constrained('proyek')->onDelete('cascade');
        $table->string('photo_progress')->nullable();  // path foto progress
        $table->date('update_tgl');                  // tanggal update
        $table->integer('persentase_progress');      // 0-100
        $table->string('rencana_selanjutnya')->nullable(); // deskripsi rencana selanjutnya
        $table->text('catatan')->nullable();         // tambahan catatan progress
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proyek_progress');
    }
};
