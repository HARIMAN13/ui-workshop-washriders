<?php
$mitra = \App\Models\User::where('name', 'WashClean Surabaya Timur')->first();
echo "Mitra ID: " . $mitra->id . "\n";
$orders = \App\Models\Order::where('mitra_id', $mitra->id)->get();
echo "Total Orders: " . $orders->count() . "\n";
foreach($orders as $o) {
    echo "Order ID: " . $o->id . " Status: " . $o->status_pesanan . "\n";
}
