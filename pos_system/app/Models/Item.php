<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    protected $fillable = [
        'name', 'sku', 'barcode', 'description', 'cost_price',
        'selling_price', 'min_stock', 'max_stock', 'unit', 'is_active'
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'min_stock' => 'integer',
        'max_stock' => 'integer',
        'is_active' => 'boolean',
    ];

    public function grnItems(): HasMany
    {
        return $this->hasMany(GrnItem::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function getTotalStock(): float
    {
        return $this->grnItems()->sum('remaining_qty');
    }
}
