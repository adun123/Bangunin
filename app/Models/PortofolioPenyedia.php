<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortofolioPenyedia extends Model
{
    use HasFactory;

    protected $table = 'portofolio_penyedia';

    protected $fillable = [
        'user_id',
        'nama_portofolio',
        'jenis_layanan',
        'tanggal_mulai',
        'tanggal_selesai',
        'foto_utama',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function portofolioimages()
    {
        return $this->hasMany(PortofolioImage::class, 'portofolio_id');
    }
    public function images() // ⬅️ Ini relasi yang benar untuk gambar portofolio
    {
        return $this->hasMany(PortofolioImage::class, 'portofolio_id');
    }
}
