<?php

namespace Modules\Cart\Facade;


use App\Models\Color;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cookie;

class CartService
{
    protected $cart;

    public function __construct()
    {
        $this->cart = collect(json_decode(request()->cookie('cart', $this->cart), true)) ?? collect([]);
        //$this->cart = session()->get('cart') ?? collect([]);
    }

    /**
     * @param array $values
     * @return $this
     */
    public function put(array $values): static
    {
        // never store the computed info (product / color / size) in the cookie
        unset($values['product'], $values['color'], $values['size']);

        $this->cart = collect($this->cart)->put($values['id'], $values);
        Cookie::queue('cart', $this->cart->toJson(), 7 * 24 * 60);

        //session()->put('cart', $this->cart);

        return $this;
    }

    protected function find(int $productID, int $colorID, int $sizeID = 0)
    {
        return collect($this->cart)->first(function ($item) use ($productID, $colorID, $sizeID) {
            return (int) $item['product_id'] === $productID
                && (int) $item['color_id'] === $colorID
                && (int) ($item['size_id'] ?? 0) === $sizeID;
        });
    }

    /**
     * @param int $productID
     * @param int $colorID
     * @param mixed $number
     * @param int $sizeID
     * @return $this
     */
    public function update(int $productID, int $colorID, mixed $number, int $sizeID = 0): static
    {
        // work on the stored item only (get() adds product/color info that must not be saved in the cookie)
        $product = collect($this->find($productID, $colorID, $sizeID));

        if (is_numeric($number)) {
            $product = $product->merge(['number' => $product['number'] + 1]);
        }
        if (is_array($number)) {
            $product = $product->merge($number);
        }

        $this->put($product->toArray());

        return $this;
    }

    /**
     * @return bool
     */
    public function has(int $productID, int $colorID, int $sizeID = 0): bool
    {
        return !is_null($this->find($productID, $colorID, $sizeID));
    }

    /**
     * @return array
     */
    public function get(int $productID, int $colorID, int $sizeID = 0): array
    {
        $item = $this->find($productID, $colorID, $sizeID);

        return $this->withInfo($item);
    }

    protected function withInfo(array $item): array
    {
        $item['size_id'] = (int) ($item['size_id'] ?? 0);
        $item['product'] = $this->productInfo($item['product_id'], (int) $item['color_id'], $item['size_id']);
        $item['color'] = $this->colorInfo($item['color_id']);
        $item['size'] = $this->sizeInfo($item['size_id']);

        return $item;
    }

    /**
     * @return Collection
     */
    public function all(): Collection
    {
        $this->cart = collect($this->cart)->map(function ($item) {
            $info = $this->productInfo($item['product_id'], (int) $item['color_id'], (int) ($item['size_id'] ?? 0));
            if ($info === null) {
                return null; // product was deleted after being added to the cart
            }
            return $this->withInfo($item);
        })->filter();
        return $this->cart;
    }

    /**
     * @return int
     */
    public function totalAmount(): int
    {
        return $this->all()->sum(function ($item) {
            return $item['product']['final_price'] * $item['number'];
        });
    }

    /**
     * @return int
     */
    public function count(): int
    {
        return $this->cart->sum(function ($item) {
            return $item['number'];
        });
    }

    /**
     * @param $id
     * @return $this
     */
    public function delete($id): static
    {
        $this->cart = collect($this->cart)->filter(function ($item) use ($id) {
            return $item['id'] != $id;
        });

        Cookie::queue('cart', $this->cart->toJson(), 7 * 24 * 60);
        //session()->put('cart', $this->cart);

        return $this;
    }

    /**
     * @return $this
     */
    public function flush()
    {
        $this->cart = '';
        Cookie::queue('cart', $this->cart);

        return $this;
    }

    /**
     * @param int $id
     * @return array
     */
    protected function productInfo(int $id, int $colorID = 0, int $sizeID = 0): ?array
    {
        $product = Product::query()->firstWhere('id', $id);
        if (!$product) {
            return null;
        }
        return ['price' => $product->price, 'discount' => $product->discount, 'final_price' => $product->final_price, 'discount_amount' => $product->discount_amount, 'title' => $product->title, 'en_title' => $product->en_title, 'image' => $product->image, 'inventory' => $product->stockFor($colorID, $sizeID)];
    }

    /**
     * @param int $id
     * @return array
     */
    protected function colorInfo(int $id): array
    {
        if ($id != 0) {
            $color = Color::query()->firstWhere('id', $id);
            return ['name' => $color->name, 'hex' => $color->hex];
        } else {
            return [];
        }
    }

    /**
     * @param int $id
     * @return array
     */
    protected function sizeInfo(int $id): array
    {
        $size = $id ? Size::query()->find($id) : null;

        return $size ? ['name' => $size->name] : [];
    }
}
