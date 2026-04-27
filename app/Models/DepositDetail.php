<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepositDetail extends Model
{
    use HasFactory;

    protected $table = 'deposit_details';

    protected $fillable = [
        'deposit_date',
        'deposit_amount',
    ];

    protected $casts = [
        'deposit_date' => 'date',
        'deposit_amount' => 'decimal:2',
    ];
}
