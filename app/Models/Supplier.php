<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Supplier extends Model
{
    protected $fillable = ['name', 'contact_email', 'phone'];

    protected function contactEmail(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value) => $value !== null && trim($value) !== '' ? strtolower(trim($value)) : null,
        );
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function stockLogs(): HasManyThrough
    {
        return $this->hasManyThrough(StockLog::class, Product::class);
    }
}
