<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DepositDetail extends Model
{
    use HasFactory;

    protected $table = 'deposit_details';

    protected $fillable = [
        'bank_id',
        'deposit_date',
        'deposit_amount',
    ];

    protected $casts = [
        'deposit_date' => 'date',
        'deposit_amount' => 'decimal:2',
    ];

    /**
     * Get the bank that owns this deposit.
     */
    public function bank(): BelongsTo
    {
        return $this->belongsTo(BankDetail::class, 'bank_id');
    }
}
