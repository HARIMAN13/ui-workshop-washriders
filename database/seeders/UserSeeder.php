<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin
        $admin = User::updateOrCreate(['email' => 'admin@washriders.com'], [
            'name'     => 'Administrator',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'phone'    => '081234567001',
            'address'  => 'Kantor Pusat WashRiders, Surabaya',
            'is_active'=> true,
        ]);

        // 2. Mitra
        $mitra = User::updateOrCreate(['email' => 'mitra@washriders.com'], [
            'name'           => 'WashClean Surabaya Timur',
            'password'       => Hash::make('mitra123'),
            'role'           => 'mitra',
            'phone'          => '081234567002',
            'address'        => 'Jl. Raya Mulyosari No. 12, Surabaya Timur',
            'latitude'       => -7.2756,
            'longitude'      => 112.7881,
            'wallet_balance' => 150000,
            'is_active'      => true,
        ]);

        // 3. Kurir (pegawai cabang mitra)
        User::updateOrCreate(['email' => 'kurir@washriders.com'], [
            'name'      => 'Budi Kurir',
            'password'  => Hash::make('kurir123'),
            'role'      => 'kurir',
            'mitra_id'  => $mitra->id,
            'phone'     => '081234567003',
            'address'   => 'Surabaya Timur',
            'latitude'  => -7.2780,
            'longitude' => 112.7900,
            'is_active' => true,
        ]);

        // 4. Customer
        User::updateOrCreate(['email' => 'customer@washriders.com'], [
            'name'           => 'Rafi Hariman',
            'password'       => Hash::make('customer123'),
            'role'           => 'customer',
            'phone'          => '081234567004',
            'address'        => 'Jl. Kenjeran No. 45, Surabaya',
            'latitude'       => -7.2500,
            'longitude'      => 112.7700,
            'points'         => 500,
            'wallet_balance' => 50000,
            'member_code'    => 'WR-' . strtoupper(Str::random(6)),
            'is_active'      => true,
        ]);
    }
}
