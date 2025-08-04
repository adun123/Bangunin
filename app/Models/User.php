<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\PerusahaanPenyedia;
use App\Models\PortofolioPenyedia;
use App\Models\PortofolioImage;
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'profile_photo',
        'status',
        'nickname',
        'alamat',
        'country',
        'gender'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    // User.php
public function perusahaan() {
    return $this->hasOne(Perusahaan::class);
}

public function portofolioPenyedia() {
    return $this->hasMany(PortofolioPenyedia::class);
}

public function sentMessages() {
    return $this->hasMany(Chat::class, 'from_user_id');
}

public function receivedMessages() {
    return $this->hasMany(Chat::class, 'to_user_id');
}


public function proyeks()
{
    return $this->hasMany(Proyek::class, 'customer_id');
}


}
