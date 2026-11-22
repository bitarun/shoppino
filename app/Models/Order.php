<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Discount\Entities\Discount;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'address_id', 'amount', 'post_amount', 'discount_id', 'payable', 'status', 'pay_gateway','factor', 'call', 'tracking_serial', 'stock_taken',
    ];

    /** Unpaid online orders older than one hour. */
    public function scopeStaleUnpaid($query)
    {
        return $query->where('status', 'unpaid')->where('pay_gateway', '!=', 'cash')->where('updated_at', '<=', now()->subHour());
    }

    /**
     * Cancel an unpaid order. Stock and discount code are given back only if the order had taken them.
     */
    public function cancelUnpaid(): bool
    {
        if ($this->status !== 'unpaid') {
            return false;
        }

        if ($this->stock_taken) {
            foreach ($this->products as $item) {
                $number = (int) $item->pivot->number;

                $product = Product::query()->find($item->id);
                if ($product) {
                    $product->adjustStock((int) $item->pivot->color_id, (int) $item->pivot->size_id, $number);
                    $product->update(['sold' => max(0, $product->sold - $number)]);
                }
            }

            if ($this->discount) {
                $this->discount->update(['used' => max(0, $this->discount->used - 1)]);
            }
        }

        $this->update(['status' => 'canceled', 'discount_id' => null, 'stock_taken' => false]);

        return true;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class)->withPivot('id', 'number', 'price', 'discount', 'color_id', 'size_id');
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function discount()
    {
        return $this->belongsTo(Discount::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
