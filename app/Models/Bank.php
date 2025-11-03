<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    use HasFactory;

    protected $table = 'bank';
    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'code',
        'account_number',
        'account_name',
        'address',
        'note',
        'status',
        'payos_config'
    ];
}
