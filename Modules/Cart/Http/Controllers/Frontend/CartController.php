<?php

namespace Modules\Cart\Http\Controllers\Frontend;

use App\Models\Product;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Cart\Facade\Cart;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('cart::Frontend/index');
    }

    /**
     * Update the number of a cart item (validated against the inventory).
     */
    public function update($productID, $colorID, $number)
    {
        $number = (int) $number;

        if (!Cart::has((int) $productID, (int) $colorID)) {
            return response()->json(['message' => 'این کالا در سبد خرید شما وجود ندارد.'], 404);
        }

        $item = Cart::get((int) $productID, (int) $colorID);
        $inventory = (int) $item['product']['inventory'];

        if ($inventory < 1) {
            return response()->json([
                'message' => 'موجودی این کالا تمام شده است. لطفاً آن را از سبد خرید حذف کنید.',
                'code' => 'out_of_stock',
            ], 422);
        }

        if ($number < 1) {
            return response()->json(['message' => 'تعداد کالا نمی‌تواند کمتر از ۱ باشد.'], 422);
        }

        if ($number > $inventory) {
            return response()->json([
                'message' => 'حداکثر موجودی این کالا ' . engToPersian($inventory) . ' عدد است.',
                'code' => 'max_inventory',
                'inventory' => $inventory,
            ], 422);
        }

        Cart::update((int) $productID, (int) $colorID, ['number' => $number]);

        return json_encode($this->getProducts());
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('cart::create');
    }

    /**
     * Add a product to the cart (validated against the inventory).
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function put(Request $request)
    {
        $product = Product::query()->find($request->product_id);

        if (!$product) {
            return response()->json(['message' => 'این کالا پیدا نشد.'], 404);
        }

        if ($product->inventory < 1) {
            return response()->json([
                'message' => 'متأسفانه موجودی این کالا تمام شده است.',
                'code' => 'out_of_stock',
            ], 422);
        }

        $colorID = (int) $request->color_id;

        if ($product->colors()->exists()) {
            if (!$colorID) {
                return response()->json(['message' => 'لطفاً رنگ کالا را انتخاب کنید.', 'code' => 'color_required'], 422);
            }
            if (!$product->colors()->whereKey($colorID)->exists()) {
                return response()->json(['message' => 'رنگ انتخاب‌شده برای این کالا معتبر نیست.'], 422);
            }
        } else {
            $colorID = 0;
        }

        $inCart = Cart::has($product->id, $colorID) ? (int) Cart::get($product->id, $colorID)['number'] : 0;

        if ($inCart + 1 > $product->inventory) {
            return response()->json([
                'message' => 'شما تمام موجودی این کالا (' . engToPersian($product->inventory) . ' عدد) را در سبد خرید دارید.',
                'code' => 'max_inventory',
            ], 422);
        }

        if ($inCart) {
            Cart::update($product->id, $colorID, 1);
        } else {
            Cart::put([
                'id' => uniqid('', true),
                'product_id' => $product->id,
                'color_id' => $colorID,
                'number' => 1,
            ]);
        }

        return response()->json([
            'message' => 'کالا به سبد خرید اضافه شد.',
            'count' => Cart::count(),
        ]);
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('cart::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('cart::edit');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return string
     */
    public function destroy($id)
    {
        Cart::delete($id);
        $products = $this->getProducts();
        return json_encode($products);
    }

    protected function getProducts()
    {
        $cart = Cart::all();

        $allProductsPrice = $cart->sum(function ($item) {
            return $item['product']['price'] * $item['number'];
        });

        $allProductsDiscount = $cart->sum(function ($item) {
            return ($item['product']['price'] - ($item['product']['discount'] * $item['product']['price']) / 100) * $item['number'];
        });

        return [$cart, $allProductsPrice, $allProductsDiscount];
    }
}
