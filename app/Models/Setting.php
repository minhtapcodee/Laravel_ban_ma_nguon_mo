<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;
    protected $table = 'setting';

    protected $fillable = [
        'site_title',
        'site_logo',
        'site_favicon',
        'site_description',
        'site_keywords',
        'site_company',
        'site_time',
        'contact_email',
        'contact_phone',
        'facebook_link',
        'telegram_link',
        'zalo_link',
        'google_analytics',
        'client_id',
    ];
}