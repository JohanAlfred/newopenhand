<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SupplierPayment extends Model
{
    protected $fillable = [
        'payment_number', 'supplier_id', 'grn_id', 'date', 'amount', 'payment_method',
        'cash_amount', 'bank_amount', 'bank_name', 'cheque_number', 'notes'
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
        'cash_amount' => 'decimal:2',
        'bank_amount' => 'decimal:2',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function grn(): BelongsTo
    {
        return $this->belongsTo(Grn::class);
    }

    public function cheques(): HasMany
    {
        return $this->hasMany(Cheque::class, 'supplier_payment_id');
    }

    public static function generatePaymentNumber(): string
    {
        $lastPayment = self::orderBy('id', 'desc')->first();
        $nextNumber = $lastPayment ? (intval(substr($lastPayment->payment_number, 3)) + 1) : 1;
        return 'SPY-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }
}
