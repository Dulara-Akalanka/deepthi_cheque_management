<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BankDetail extends Model
{
    use HasFactory;

    protected $table = 'bank_details';

    protected $fillable = [
        'bank_name',
        'status',
    ];

    /**
     * Get all cheque details for this bank.
     */
    public function cheques(): HasMany
    {
        return $this->hasMany(ChequeDetail::class, 'bank_id');
    }
}
