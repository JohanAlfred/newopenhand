<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    protected $fillable = [
        'invoice_number', 'customer_id', 'date', 'sub_total', 'discount_amount',
        'discount_percent', 'total_amount', 'paid_amount', 'balance_amount',
        'payment_status', 'payment_method', 'notes'
    ];

    protected $casts = [
        'date' => 'date',
        'sub_total' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'discount_percent' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance_amount' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function paymentAllocations(): HasMany
    {
        return $this->hasMany(PaymentAllocation::class);
    }

    public function editedSalesLogs(): HasMany
    {
        return $this->hasMany(EditedSalesLog::class);
    }

    public static function generateInvoiceNumber(): string
    {
        $lastSale = self::orderBy('id', 'desc')->first();
        $nextNumber = $lastSale ? (intval(substr($lastSale->invoice_number, 3)) + 1) : 1;
        return 'INV-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }
}
