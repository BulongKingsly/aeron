<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Order extends Model
{
    /**
     * Intentionally excludes user_id so ownership is always assigned from the authenticated user.
     *
     * @var list<string>
     */
    protected $fillable = [
        'order_number',
        'customer_name',
        'status',
        'notes',
    ];

    protected function orderNumber(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => strtoupper(trim($value)),
        );
    }

    protected function totalAmount(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->relationLoaded('products')
                ? $this->products->sum(fn (Product $product) => $product->pivot->quantity * (float) $product->pivot->unit_price)
                : 0.0,
        );
    }

    protected function formattedTotal(): Attribute
    {
        return Attribute::make(
            get: fn () => '₱'.number_format((float) $this->total_amount, 2),
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
            ->withPivot(['quantity', 'unit_price'])
            ->withTimestamps();
    }
}
