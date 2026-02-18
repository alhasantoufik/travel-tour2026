<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurrencyRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'currency',      // e.g., USD, EUR
        'rate',          // rate against BDT or base currency
    ];

    public $timestamps = false;
}
