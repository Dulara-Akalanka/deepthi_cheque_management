<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChequeDetail extends Model
{
    use HasFactory;

    protected $table = 'cheque_details';

    protected $fillable = [
        'bank_id',
        'date',
        'company_name',
        'amount',
        'cheque_no',
        'cheque_settle',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
        'cheque_settle' => 'boolean',
    ];

    /**
     * Get the bank that owns this cheque.
     */
    public function bank(): BelongsTo
    {
        return $this->belongsTo(BankDetail::class, 'bank_id');
    }
}
