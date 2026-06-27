<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'kategori', 'qty', 'harga_satuan', 'subtotal', 'ukuran',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
