<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Notify extends Model
{
    use HasFactory;

    protected $table = 'notify';
    protected $primaryKey = 'id';

    protected $fillable = [
        'title',
        'content',
    ];

    public function getTimeSinceJoinedAttribute()
    {
        return Carbon::parse($this->created_at)->diffForHumans();
    }
}


