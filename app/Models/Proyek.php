<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyek extends Model
{
    use HasFactory;

    protected $table = 'proyek';

    protected $fillable = [
        'customer_id',
        'penyedia_id',
        'nomor_kontrak',
        'bidang_jasa',
        'judul_proyek',
        'lokasi',
        'durasi',
        'deskripsi',
        'rincian_material',
        'nilai_kontrak',
        'status',
    ];

    // Relasi ke User (Customer)
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    // Relasi ke User (Penyedia)
    public function penyedia()
    {
        return $this->belongsTo(User::class, 'penyedia_id');
    }
    public function progress()
{
    return $this->hasMany(ProyekProgress::class);
}
public function lastProgress()
{
    return $this->hasOne(ProyekProgress::class)->latestOfMany('update_tgl');
}

}
