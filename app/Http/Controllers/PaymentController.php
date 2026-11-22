<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Modules\Cart\Facade\Cart;
use Shetabit\Multipay\Exceptions\InvalidPaymentException;
use Shetabit\Multipay\Invoice;
use App\Models\Payment;
use Shetabit\Payment\Facade\Payment as ShetabitPayment;

class PaymentController extends Controller
{
    public function index()
    {
        $gateway = session('order.pay-gateway');

        if (!in_array($gateway, ['saman', 'zarrinpal', 'cash'], true)) {
            alert()->error('روش پرداخت انتخاب نشده', 'لطفاً یکی از روش‌های پرداخت را انتخاب کنید.');
            return redirect()->route('payment-info');
        }

        if ($gateway == 'zarrinpal') {
            alert()->info('درگاه زرین‌پال', $this->zarrinpalPayment());
            return redirect()->route('payment-info');
        }

        $cart = Cart::all();

        if ($cart->isEmpty()) {
            return redirect('/cart');
        }

        // Re-check the inventory right before creating the order.
        foreach ($cart as $item) {
            $inventory = (int) Product::query()->find($item['product_id'])?->stockFor((int) $item['color_id'], (int) $item['size_id']);
            if ($inventory < $item['number']) {
                alert()->error('موجودی کافی نیست', 'موجودی «' . $item['product']['title'] . '» تغییر کرده است. لطفاً سبد خرید خود را بررسی کنید.');
                return redirect('/cart');
            }
        }

        try {
            $call = session()->has('order.call') ? session('order.call') : 0;

            $order = Order::query()->create([
                'user_id' => auth()->user()->id,
                'address_id' => session('order.addressID'),
                'amount' => session('order.cart-amount'),
                'post_amount' => session('order.post-price'),
                'discount_id' => session('order.discount-id'),
                'payable' => session('order.amount'),
                'pay_gateway' => $gateway,
                'factor' => session('order.factor'),
                'call' => $call,
            ]);

            // one row per product + color + size (the same product may appear several times)
            foreach ($cart as $item) {
                $order->products()->attach($item['product_id'], [
                    'number' => $item['number'],
                    'price' => $item['product']['price'],
                    'discount' => $item['product']['discount'],
                    'color_id' => $item['color_id'] ?: null,
                    'size_id' => $item['size_id'] ?: null,
                ]);
            }

            if ($gateway == 'saman') {
                return $this->samanPayment($order);
            }

            return $this->cashPayment($order);

        } catch (\Exception $e) {
            report($e);
            alert()->error('خطا!', 'ثبت سفارش با مشکل روبه‌رو شد. لطفاً دوباره تلاش کنید.');
            return redirect()->route('payment-info');
        }
    }

    public function profilePayment($orderID)
    {
        // users may only pay their own orders
        $order = Order::query()->where('user_id', auth()->id())->findOrFail($orderID);
        try {
            if ($order->pay_gateway == 'saman') {
                return $this->samanPayment($order, true);

            } else if ($order->pay_gateway == 'zarrinpal') {
                alert()->info('درگاه زرین‌پال', $this->zarrinpalPayment());
                return back();
            }

        } catch (\Exception $e) {
            alert()->error('خطا!', $e->getMessage());
            return back();
        }
    }

    public function callback(Request $request)
    {
        $payment = Payment::query()->where('transaction_id', $request->transactionId)->firstOrFail();
        $order = $payment->order;

        // only the owner of the order may finish its payment
        abort_unless($order->user_id === auth()->id(), 403);

        // already verified (page refreshed / callback replayed): never decrease stock or use the discount twice
        if ($payment->status == 1) {
            return redirect(route('index'));
        }

        try {
            ShetabitPayment::via('local')->amount($order->payable)->transactionId($request->transactionId)->verify();

            $payment->update([
                'status' => 1,
            ]);

            $payment->order->update([
                'status' => 'paid',
            ]);

            alert()->success('', 'با تشکر از پرداخت شما!');


        } catch (InvalidPaymentException $exception) {

            if (!$request['profile']) {

                $this->changeProductInventory($order->products);
                $order->update(['stock_taken' => true]);

                $discount = $order->discount;
                if ($discount) {
                    $this->changeDiscountUsed($discount);
                }

                $this->flushCart();
            }

            alert()->error('خطا!', 'عملیات پرداخت ناموفق بود!');

            return redirect(route('index'));
        }

        if (!$request['profile']) {

            $this->changeProductInventory($order->products);
            $order->update(['stock_taken' => true]);

            $discount = $order->discount;
            if ($discount) {
                $this->changeDiscountUsed($discount);
            }

            $this->flushCart();
        }

        return redirect(route('index'));
    }

    protected function samanPayment($order, $profile = false)
    {
        $invoice = new Invoice;
        $invoice->amount($order->payable);

        return ShetabitPayment::via('local')->callbackUrl('/payment/callback?profile='.$profile)->purchase($invoice, function ($driver, $transactionId) use ($order) {

            $order->payments()->create([
                'transaction_id' => $transactionId,
                'status' => 0,
            ]);

        })->pay()->render();
    }

    protected function zarrinpalPayment()
    {
        return 'درگاه پرداخت زرین‌پال به‌زودی فعال می‌شود. لطفاً روش دیگری را انتخاب کنید.';
    }

    protected function cashPayment($order)
    {
        $order->update([
            'status' => 'processing',
        ]);

        $discount = $order->discount;
        if ($discount) {
            $this->changeDiscountUsed($discount);
        }

        $this->changeProductInventory($order->products);
        $order->update(['stock_taken' => true]);

        $this->flushCart();

        alert()->success('حله!', 'سفارش شما با موفقیت ثبت شد.');
        return redirect(route('index'));
    }

    protected function changeProductInventory($products)
    {
        foreach ($products as $item) {
            $number = (int) $item->pivot->number;

            $product = Product::query()->findOrFail($item->id);
            $product->adjustStock((int) $item->pivot->color_id, (int) $item->pivot->size_id, -$number);
            $product->increment('sold', $number);
        }
    }

    protected function changeDiscountUsed($discount)
    {
        $discount->used += 1;
        $discount->save();
    }

    protected function flushCart()
    {
        Cart::flush();
        session()->forget('order');
    }
}
