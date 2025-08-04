<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'kategori',
        'main_image',
        'photos',
    ];

    protected $casts = [
        'photos' => 'array', // otomatis decode JSON ke array
    ];
}
