<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'address', 'opening_balance', 'is_active'
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function grns(): HasMany
    {
        return $this->hasMany(Grn::class);
    }

    public function supplierPayments(): HasMany
    {
        return $this->hasMany(SupplierPayment::class);
    }

    public function getPayable(): float
    {
        return $this->grns()->whereIn('payment_status', ['pending', 'partial'])
            ->sum('balance_amount');
    }
}
