<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id', 'kurir_id', 'mitra_id',
        'status_pesanan', 'tipe_order', 'metode_pengambilan',
        'berat_cucian', 'weight_actual', 'subtotal_laundry',
        'biaya_ongkir', 'commission_amount', 'diskon_voucher', 'poin_didapat', 'denda', 'total_harga',
        'status_pembayaran', 'metode_pembayaran',
        'latitude', 'longitude', 'jarak_km',
        'catatan', 'alasan_batal', 'kurir_accepted_at',
        'pickup_name', 'pickup_phone', 'pickup_address',
        'pickup_photo', 'delivery_photo',
    ];

    protected function casts(): array
    {
        return [
            'kurir_accepted_at' => 'datetime',
            'berat_cucian'      => 'decimal:2',
            'jarak_km'          => 'decimal:2',
        ];
    }

    /* ============================================
       RELATIONSHIPS
       ============================================ */

    public function customer(): BelongsTo { return $this->belongsTo(User::class, 'customer_id'); }
    public function kurir(): BelongsTo    { return $this->belongsTo(User::class, 'kurir_id'); }
    public function mitra(): BelongsTo    { return $this->belongsTo(User::class, 'mitra_id'); }

    public function items(): HasMany   { return $this->hasMany(OrderItem::class); }
    public function ratings(): HasMany { return $this->hasMany(Rating::class); }
    public function chats(): HasMany   { return $this->hasMany(Chat::class); }

    /* ============================================
       STATUS COLOR HELPERS (for badges)
       ============================================ */

    public function getStatusColorAttribute(): string
    {
        return match ($this->status_pesanan) {
            'mencari kurir'           => 'bg-amber-500/15 text-amber-700',
            'menunggu konfirmasi'     => 'bg-amber-500/15 text-amber-700',
            'menunggu penugasan'      => 'bg-pink-500/15 text-pink-700',
            'otw jemput'              => 'bg-blue-500/15 text-blue-700',
            'tiba di lokasi jemput'   => 'bg-cyan-500/15 text-cyan-700',
            'menunggu pembayaran'     => 'bg-yellow-500/15 text-yellow-700',
            'otw mitra'               => 'bg-blue-600/15 text-blue-800',
            'tiba di mitra'           => 'bg-indigo-400/15 text-indigo-600',
            'sedang dicuci'           => 'bg-indigo-500/15 text-indigo-700',
            'sedang dilipat'          => 'bg-purple-500/15 text-purple-700',
            'siap dikirim'            => 'bg-sky-500/15 text-sky-700',
            'otw antar'               => 'bg-orange-500/15 text-orange-700',
            'selesai'                 => 'bg-emerald-500/15 text-emerald-700',
            'dibatalkan'              => 'bg-red-500/15 text-red-700',
            default                   => 'bg-slate-500/15 text-slate-600',
        };
    }

    public function getPaymentColorAttribute(): string
    {
        return match ($this->status_pembayaran) {
            'lunas'       => 'bg-emerald-500/15 text-emerald-700',
            'belum lunas' => 'bg-red-500/15 text-red-700',
            default       => 'bg-slate-500/15 text-slate-600',
        };
    }

    /* ============================================
       ONGKIR CALCULATION (Haversine)
       ============================================ */

    /**
     * Hitung jarak (km) antara dua titik koordinat menggunakan Haversine formula.
     * Base: Rp 8.000 (max 5 km). Tambahan: Rp 1.000/km setelahnya.
     */
    public static function hitungOngkir(float $lat1, float $lng1, float $lat2, float $lng2): array
    {
        $earthRadius = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $jarak = round($earthRadius * $c, 2);

        $ongkir = 8000; // base price
        if ($jarak > 5) {
            $ongkir += ceil($jarak - 5) * 1000;
        }

        return ['jarak_km' => $jarak, 'ongkir' => (int) $ongkir];
    }
}
