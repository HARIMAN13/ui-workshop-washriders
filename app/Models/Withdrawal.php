<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    protected $fillable = [
        'mitra_id', 'jumlah', 'status', 'catatan_admin',
    ];

    public function mitra() { return $this->belongsTo(User::class, 'mitra_id'); }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending'  => 'bg-amber-500/15 text-amber-700',
            'diproses' => 'bg-blue-500/15 text-blue-700',
            'selesai'  => 'bg-emerald-500/15 text-emerald-700',
            'ditolak'  => 'bg-red-500/15 text-red-700',
            default    => 'bg-slate-500/15 text-slate-600',
        };
    }
}
