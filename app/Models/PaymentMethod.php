<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = [
        'bank_name',
        'branch_name',
        'account_name',
        'account_number',
        'swift',
        'routing_number',
        'logo',
    ];
}
