<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{
    use HasFactory;

    protected $table = 'perusahaans';

    protected $fillable = [
        'user_id',
        'nama_pt',
        'bidang_jasa',
        'lokasi',
        'tahun_berdiri',
        'photo_perusahaan',
        'deskripsi',
        'mengapa_memilih_kami',
        'rating',

    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function reviews()
{
    return $this->hasMany(PerusahaanReview::class);
}

}
