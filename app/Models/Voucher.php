<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Voucher extends Model
{
    use HasFactory;

    protected $table = 'vouchers';

    protected $fillable = [
        'code',
        'discount',
        'expires_at',
        'max_uses',   // Số lượt sử dụng tối đa
        'used_count', // Số lượt đã sử dụng
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    // Kiểm tra voucher đã hết hạn chưa
    public function isExpired()
    {
        return Carbon::now()->greaterThan($this->expires_at);
    }

    // Kiểm tra voucher còn sử dụng được không
    public function isValid()
    {
        return !$this->isExpired() && $this->used_count < $this->max_uses;
    }

    // Sử dụng voucher (tăng số lượt sử dụng)
    public function useVoucher()
    {
        if ($this->isValid()) {
            $this->increment('used_count');
            return true;
        }
        return false;
    }
}



// $voucher = Voucher::where('code', 'ABC123')->first();

// if ($voucher) {
//     if ($voucher->isValid()) {
//         $voucher->useVoucher();
//         echo "Voucher đã được sử dụng!";
//     } else {
//         echo "Voucher đã hết hạn hoặc đạt giới hạn sử dụng!";
//     }
// } else {
//     echo "Voucher không tồn tại!";
// }
