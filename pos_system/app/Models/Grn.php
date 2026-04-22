<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grn extends Model
{
    protected $fillable = [
        'grn_number', 'supplier_id', 'date', 'total_amount', 'paid_amount',
        'balance_amount', 'payment_status', 'notes'
    ];

    protected $casts = [
        'date' => 'date',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance_amount' => 'decimal:2',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function grnItems(): HasMany
    {
        return $this->hasMany(GrnItem::class);
    }

    public function supplierPayments(): HasMany
    {
        return $this->hasMany(SupplierPayment::class);
    }

    public static function generateGrnNumber(): string
    {
        $lastGrn = self::orderBy('id', 'desc')->first();
        $nextNumber = $lastGrn ? (intval(substr($lastGrn->grn_number, 4)) + 1) : 1;
        return 'GRN-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }
}
