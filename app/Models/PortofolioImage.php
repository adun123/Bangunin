<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortofolioImage extends Model
{
    use HasFactory;

    protected $table = 'portofolio_images';

    protected $fillable = [
        'portofolio_id',
        'image_path',
    ];

    public function portofolio()
    {
        return $this->belongsTo(PortofolioPenyedia::class, 'portofolio_id');
    }
}
