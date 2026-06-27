<?php
$mitra = \App\Models\User::where('name', 'WashClean Surabaya Timur')->first();
$orders = \App\Models\Order::latest('id')->take(2)->get();
foreach($orders as $o) {
    $o->update(['mitra_id' => $mitra->id, 'status_pesanan' => 'selesai']);
    echo 'Updated order ' . $o->id . ' to mitra ' . $mitra->id . PHP_EOL;
}
