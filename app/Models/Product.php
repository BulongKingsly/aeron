<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    /**
     * Intentionally excludes user_id so ownership is always assigned from the authenticated user.
     *
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'supplier_id',
        'sku',
        'name',
        'brand',
        'flavor',
        'description',
        'image',
        'price',
        'stock',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
        ];
    }

    protected function sku(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => strtoupper(trim($value)),
        );
    }

    protected function flavor(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value) => $value !== null && trim($value) !== '' ? trim($value) : null,
        );
    }

    protected function formattedPrice(): Attribute
    {
        return Attribute::make(
            get: fn () => '₱'.number_format((float) $this->price, 2),
        );
    }

    protected function stockStatus(): Attribute
    {
        return Attribute::make(
            get: fn () => match (true) {
                $this->stock === 0 => 'Out of Stock',
                $this->stock < 5 => 'Low Stock',
                default => 'In Stock',
            },
        );
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                if ($this->image) {
                    return asset($this->image);
                }

                $slug = $this->relationLoaded('category') ? $this->category?->slug : null;

                return match ($slug) {
                    'black-teo-transparent' => asset('images/hero/black-teo.png'),
                    'black-elite-pro' => asset('images/hero/black-elite-pro.png'),
                    'xblack-clear-v2' => asset('images/hero/xblack-clear-v2.png'),
                    default => asset('images/hero/black-teo.png'),
                };
            },
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function stockLogs(): HasMany
    {
        return $this->hasMany(StockLog::class);
    }

    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class)
            ->withPivot(['quantity', 'unit_price'])
            ->withTimestamps();
    }

    public function adjustStock(int $delta, ?string $reason = null, ?int $userId = null): void
    {
        DB::transaction(function () use ($delta, $reason, $userId) {
            $product = static::lockForUpdate()->findOrFail($this->id);
            $new = $product->stock + $delta;

            if ($new < 0) {
                throw new \RuntimeException('Not enough stock to complete this adjustment.');
            }

            $product->update(['stock' => $new]);

            $product->stockLogs()->create([
                'user_id' => $userId,
                'change' => $delta,
                'stock_after' => $new,
                'reason' => $reason ?: 'Manual adjustment',
            ]);

            $this->stock = $new;
        });
    }
}
