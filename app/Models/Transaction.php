<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'sepay_id',
        'gateway',
        'transaction_date',
        'account_number',
        'sub_account',
        'code',
        'content',
        'transfer_type',
        'description',
        'transfer_amount',
        'reference_code',
        'accumulated',
        'email'
    ];
}
