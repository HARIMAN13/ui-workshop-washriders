<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role',
        'mitra_id', 'phone', 'address',
        'latitude', 'longitude',
        'points', 'wallet_balance', 'member_code',
        'pelanggaran_berat_count', 'is_active', 'is_working',
        'status_approval', 'ktp_photo', 'sim_photo', 'stand_photo'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
            'latitude'          => 'decimal:7',
            'longitude'         => 'decimal:7',
        ];
    }

    /* ============================================
       ROLE HELPERS
       ============================================ */

    public function isAdmin(): bool    { return $this->role === 'admin'; }
    public function isMitra(): bool    { return $this->role === 'mitra'; }
    public function isKurir(): bool    { return $this->role === 'kurir'; }
    public function isCustomer(): bool { return $this->role === 'customer'; }

    /* ============================================
       RELATIONSHIPS
       ============================================ */

    /** Kurir belongs to a Mitra branch. */
    public function mitra()
    {
        return $this->belongsTo(User::class, 'mitra_id');
    }

    /** Mitra has many Kurir under its branch. */
    public function kurirCabang()
    {
        return $this->hasMany(User::class, 'mitra_id');
    }

    /** Customer has many addresses */
    public function addresses()
    {
        return $this->hasMany(UserAddress::class);
    }

    /** If this user is a kurir, get their mitra/cabang. */
    public function mitraCabangOwner()
    {
        return $this->belongsTo(User::class, 'mitra_id');
    }

    /** Orders placed by this customer. */
    public function ordersAsCustomer()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    /** Orders assigned to this kurir. */
    public function ordersAsKurir()
    {
        return $this->hasMany(Order::class, 'kurir_id');
    }

    /** Orders handled by this mitra. */
    public function ordersAsMitra()
    {
        return $this->hasMany(Order::class, 'mitra_id');
    }

    /** Vouchers redeemed by this customer (pivot). */
    public function vouchers()
    {
        return $this->belongsToMany(Voucher::class, 'user_vouchers')
                    ->withPivot('id', 'is_used', 'redeemed_at', 'expired_at')
                    ->withTimestamps();
    }

    /** Withdrawal requests by this mitra. */
    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class, 'mitra_id');
    }

    /** Ratings received (as kurir or mitra). */
    public function ratingsReceived()
    {
        return $this->hasMany(Rating::class, 'target_id');
    }

    /** Average rating score. */
    public function getAvgRatingAttribute(): float
    {
        return round($this->ratingsReceived()->avg('bintang') ?? 0, 1);
    }
}
