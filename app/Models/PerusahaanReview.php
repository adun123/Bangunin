<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerusahaanReview extends Model
{
    use HasFactory;

    protected $table = 'perusahaan_reviews';

    protected $fillable = [
        'perusahaan_id',
        'customer_id',
        'ulasan',
        'penilaian', // 1-5
    ];

    protected $casts = [
        'penilaian' => 'integer',
    ];

    // Relasi ke perusahaan
    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class);
    }

    // Relasi ke user yang memberikan ulasan (customer)
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
        public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }


}
