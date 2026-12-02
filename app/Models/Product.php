<?php

namespace App\Models;

use App\Events\ProductViewed;
use App\Http\Pivots\ProductAttributeValues;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Laravel\Scout\Searchable;

class Product extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'title', 'en_title', 'price', 'discount', 'category_id', 'brand_id', 'guarantee', 'weight', 'introduction', 'inventory', 'sold', 'views', 'special_time', 'user_id',
    ];

    protected static function booted()
    {
        // محصول که حذف می‌شود، از لیست مورد علاقه‌ی همه‌ی کاربران هم حذف شود (ردیف‌های پوشه parent=0 هستند و دست نمی‌خورند)
        static::deleting(function ($product) {
            \App\Models\Favorite::query()->where('product_id', $product->id)->where('parent', '!=', 0)->delete();
        });
    }

    /*protected static function booted()
    {
        static::retrieved(function ($product) {
            $product->increment('views');
        });
    }*/

    public function incrementViews()
    {
        $this->increment('views');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function specialProducts()
    {
        $products = Product::query()->where('special_time', '>', time())->orderBy('id', 'desc')->limit(8)->get();

        foreach ($products as $product) {

            $product->nav_title = Str::words($product->title, 4, ' ...');
            $product->con_title = Str::words($product->title, 10, ' ...');
            $product->first_price = abbreviatePrice($product->price)[0];
            $product->discounted_price = abbreviatePrice($product->final_price)[0];
            $product->unit = abbreviatePrice($product->final_price)[1];
            $product->special_date = Carbon::parse($product->special_time)->format('F d,Y H:i:s');
            //$product->setAttribute('special_date', Carbon::parse($product->special_time)->format('F d,Y H:i:s'));
        }

        return $products;
    }

    public static function productsDetails($products)
    {
        foreach ($products as $key => $product) {
            $products[$key]['fix_title'] = Str::words($product->title, 10, ' ...');
            $products[$key]['first_price'] = engToPersian(number_format($product->price));
            $products[$key]['discounted_price'] = number_format($product->final_price);
        }

        return $products;
    }

    public static function mostVisited($limit = 12)
    {
        $products = Product::query()->orderBy('views', 'desc')->limit($limit)->get();
        Product::productsDetails($products);
        return $products;
    }

    public static function bestSellers($limit = 12)
    {
        $products = Product::query()->orderBy('sold', 'desc')->limit($limit)->get();
        Product::productsDetails($products);

        return $products;
    }

    public static function newests($limit = 12)
    {
        $products = Product::query()->latest()->limit($limit)->get();
        Product::productsDetails($products);

        return $products;
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class);
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function colors()
    {
        return $this->belongsToMany(Color::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    /**
     * Does this product have color/size variants (decided by its category)?
     */
    /**
     * Stock of one color/size combination (0 = no color / no size).
     * Products without variants simply use their single inventory.
     */
    public function stockFor(int $colorId = 0, int $sizeId = 0): int
    {
        if (!$this->hasVariants()) {
            return (int) $this->inventory;
        }

        return (int) $this->variants()
            ->where('color_id', $colorId ?: null)
            ->where('size_id', $sizeId ?: null)
            ->value('inventory');
    }

    /** Add (+) or remove (-) stock of one combination and keep the product total in sync. */
    public function adjustStock(int $colorId, int $sizeId, int $delta): void
    {
        if ($this->hasVariants()) {
            $variant = $this->variants()
                ->where('color_id', $colorId ?: null)
                ->where('size_id', $sizeId ?: null)
                ->first();

            if ($variant) {
                $variant->update(['inventory' => max(0, $variant->inventory + $delta)]);
            }
            $this->syncInventoryFromVariants();

            return;
        }

        $this->update(['inventory' => max(0, $this->inventory + $delta)]);
    }

    /** True only for products whose inventory was actually split by color/size (old products stay false). */
    public function hasVariants(): bool
    {
        return $this->variants()->exists();
    }

    public function usesVariants(): bool
    {
        return (bool) $this->category?->usesVariants();
    }

    /**
     * The product inventory is the sum of its variants (used by lists, search and the cart).
     */
    public function syncInventoryFromVariants(): void
    {
        if ($this->variants()->exists()) {
            $this->update(['inventory' => (int) $this->variants()->sum('inventory')]);
        }
    }

    public function attributes()
    {
        return $this->belongsToMany(Attribute::class)->using(ProductAttributeValues::class)->withPivot('value_id');
    }

    /**
     * Get the indexable data array for the model.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        return [
            'title' => $this->title,
            'en_title' => $this->en_title,
            'brand' => $this->brand->name ?? null,
            'category' => $this->category->allParents()->pluck('title'),
        ];
    }

    public function customAttributes()
    {
        return $this->hasMany(ProductCustomAttribute::class)->orderBy('sort_order');
    }

    /**
     * All specs shown to the customer: the category attributes first, then the custom ones typed by the admin.
     * Each item: ['title' => ..., 'value' => ...]
     */
    public function specItems(): \Illuminate\Support\Collection
    {
        $attributes = $this->attributes()->get()->map(fn ($attribute) => [
            'title' => $attribute->title,
            'value' => optional($attribute->pivot->value)->value,
        ]);

        $custom = $this->customAttributes()->get()->map(fn ($row) => ['title' => $row->title, 'value' => $row->value]);

        return $attributes->concat($custom)->values();
    }

    public function attributeValues()
    {
        return $this->belongsToMany(AttributeValue::class, 'attribute_product', 'product_id', 'value_id');
    }

    public function getFinalPriceAttribute()
    {
        $finalPrice = $this->price - (($this->price * $this->discount) / 100);
        return floorPrice($finalPrice);
    }

    public function getDiscountAmountAttribute()
    {
        return floorPrice(($this->price * $this->discount) / 100);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    /*public static function rules($id = null)
    {
        return [
            'title' => ['required', 'min:10', 'max:500', Rule::unique('products')->ignore($id),],
            // ...
        ];
    }*/
}
