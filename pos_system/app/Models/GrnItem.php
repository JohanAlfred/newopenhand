<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GrnItem extends Model
{
    protected $fillable = [
        'grn_id', 'item_id', 'quantity', 'remaining_qty', 'unit_cost', 'total_cost', 'expiry_date'
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'remaining_qty' => 'decimal:2',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'expiry_date' => 'date',
    ];

    public function grn(): BelongsTo
    {
        return $this->belongsTo(Grn::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function saleItemGrnReferences(): HasMany
    {
        return $this->hasMany(SaleItemGrnReference::class);
    }
}
