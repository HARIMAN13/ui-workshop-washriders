<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode', 'nama', 'tipe', 'nilai', 'biaya_poin',
        'kuota', 'terpakai', 'berlaku_hingga', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'berlaku_hingga' => 'date',
            'is_active'      => 'boolean',
        ];
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_vouchers')
                    ->withPivot('is_used', 'redeemed_at', 'expired_at')
                    ->withTimestamps();
    }

    /** Cek masih tersedia (kuota & aktif & belum kadaluarsa). */
    public function isAvailable(): bool
    {
        if (!$this->is_active) return false;
        if ($this->berlaku_hingga->isPast()) return false;
        if ($this->kuota !== null && $this->terpakai >= $this->kuota) return false;
        return true;
    }
}
