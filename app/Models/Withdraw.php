<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Withdraw extends Model
{
    use HasFactory;

    protected $table = 'withdraw';
    protected $primaryKey = 'id';

    protected $fillable = [
        'UserID',
        'fullname',
        'bank',
        'account',
        'balance',
        'note',
        'status'
    ];

    public function getTimeSinceJoinedAttribute()
    {
        return Carbon::parse($this->created_at)->diffForHumans();
    }

}
