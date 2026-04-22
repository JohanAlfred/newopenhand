<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    protected $fillable = [
        'payment_number', 'customer_id', 'date', 'amount', 'payment_method',
        'cash_amount', 'bank_amount', 'bank_name', 'cheque_number', 'notes'
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
        'cash_amount' => 'decimal:2',
        'bank_amount' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function paymentAllocations(): HasMany
    {
        return $this->hasMany(PaymentAllocation::class);
    }

    public function cheques(): HasMany
    {
        return $this->hasMany(Cheque::class, 'payment_id');
    }

    public static function generatePaymentNumber(): string
    {
        $lastPayment = self::orderBy('id', 'desc')->first();
        $nextNumber = $lastPayment ? (intval(substr($lastPayment->payment_number, 3)) + 1) : 1;
        return 'PAY-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }
}
