<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EditedSalesLog extends Model
{
    protected $fillable = [
        'sale_id', 'old_total', 'new_total', 'changes_made', 'user_id'
    ];

    protected $casts = [
        'old_total' => 'decimal:2',
        'new_total' => 'decimal:2',
    ];

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
