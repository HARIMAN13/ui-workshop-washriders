<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = [
        'order_id', 'customer_id', 'target_id', 'target_role', 'bintang', 'ulasan',
    ];

    public function order()    { return $this->belongsTo(Order::class); }
    public function customer() { return $this->belongsTo(User::class, 'customer_id'); }
    public function target()   { return $this->belongsTo(User::class, 'target_id'); }
}
