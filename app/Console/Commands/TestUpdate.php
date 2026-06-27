<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Auth;

class TestUpdate extends Command
{
    protected $signature = 'test:update {id}';
    protected $description = 'Command description';

    public function handle()
    {
        $id = $this->argument('id');
        $order = Order::find($id);
        if (!$order) {
            $this->error("Order $id not found");
            return;
        }

        Auth::loginUsingId($order->kurir_id);
        $request = request();
        $request->headers->set('Accept', 'application/json');

        $controller = new OrderController();
        try {
            $response = $controller->updateStatus($request, $order);
            $this->info("Response Class: " . get_class($response));
            $this->info("Content: " . $response->getContent());
        } catch (\Exception $e) {
            $this->error("Exception: " . $e->getMessage());
            $this->error($e->getTraceAsString());
        }
    }
}
