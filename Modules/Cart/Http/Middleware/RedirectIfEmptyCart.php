<?php

namespace Modules\Cart\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\Cart\Facade\Cart;

class RedirectIfEmptyCart
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (! Cart::count()) {
            return redirect('/cart');
        }

        // Make sure every item in the cart is still available in the requested number.
        $items = Cart::all();

        if ($items->isEmpty()) {
            return redirect('/cart');
        }

        foreach ($items as $item) {
            $inventory = (int) $item['product']['inventory'];

            if ($inventory < 1) {
                alert()->error('کالا ناموجود است', '«' . $item['product']['title'] . '» ناموجود شده است. لطفاً آن را از سبد خرید حذف کنید.');
                return redirect('/cart');
            }

            if ($item['number'] > $inventory) {
                alert()->error('موجودی کافی نیست', 'از «' . $item['product']['title'] . '» فقط ' . engToPersian($inventory) . ' عدد موجود است. لطفاً تعداد را در سبد خرید اصلاح کنید.');
                return redirect('/cart');
            }
        }

        return $next($request);
    }
}
