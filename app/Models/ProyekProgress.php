<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProyekProgress extends Model
{
    use HasFactory;

    protected $table = 'proyek_progress';

    protected $fillable = [
        'proyek_id',
        'photo_progress',
        'update_tgl',
        'persentase_progress',
        'rencana_selanjutnya',
        'catatan',
    ];
protected $casts = [
        'update_tgl' => 'date',
    ];
    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }

    // Di dalam App\Models\User.php
public function proyeks()
{
    return $this->hasMany(Proyek::class, 'customer_id');
}

}
