<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Post extends Model
{
    use HasFactory;

    protected $table = 'post';
    protected $primaryKey = 'id';

    protected $fillable = [
        'title',
        'thumbnail',
        'content',
    ];

    public function getTimeSinceJoinedAttribute()
    {
        return Carbon::parse($this->created_at)->diffForHumans();
    }

}
