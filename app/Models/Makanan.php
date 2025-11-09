<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Makanan extends Model
{
    use HasFactory;

    // kolom yang boleh diisi (fillable)
    protected $fillable = [
        'nama',
        'kategori',
        'harga',
        'deskripsi',
        'gambar', 
    ];
}
