<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\Product;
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
        $orders = Order::query()->where('status', '=', 'unpaid')->where('pay_gateway', '!=', 'cash')->where('updated_at', '<=', now()->subHour())->get();

        foreach ($orders as $order) {
            $order->status = 'canceled';
            $order->save();

            $discount = $order->discount;
            if ($discount) {
                $discount->used -= 1;
                $discount->save();
                $order->discount_id = null;
                $order->save();
            }

            // give the stock back to the same color/size it was taken from
            foreach ($order->products as $item) {
                $number = (int) $item->pivot->number;

                $product = Product::query()->findOrFail($item->id);
                $product->adjustStock((int) $item->pivot->color_id, (int) $item->pivot->size_id, $number);
                $product->update(['sold' => max(0, $product->sold - $number)]);
            }

        }

        $this->info(count($orders) . ' unpaid orders canceled.');
    }
}
