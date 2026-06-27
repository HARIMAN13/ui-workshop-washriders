<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug', 'nama', 'harga', 'harga_label', 'satuan', 'min_order', 'image', 'deskripsi', 'poin_didapat',
        'has_ukuran', 'harga_kecil', 'harga_sedang', 'harga_besar'
    ];
}
