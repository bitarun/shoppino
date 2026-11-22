<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class CancelUnpaidOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:cancel-unpaid';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cancel unpaid orders that are older than 1 hour';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $orders = Order::query()->staleUnpaid()->get();

        foreach ($orders as $order) {
            $order->cancelUnpaid();
        }

        $this->info(count($orders) . ' unpaid orders canceled.');
    }
}
