<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Orders extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'user_id',           // 🧑 ID người dùng
        'product_id',        // 📦 ID sản phẩm
        'id_store',          // 🏬 ID cửa hàng
        'download_path',     // 📂 Đường dẫn tải xuống
        'original_price',    // 💰 Giá gốc
        'discount',
        'discount_price',    //  💸 Giảm giá
        'final_price',       // 🏷️ Giá tổng sau giảm
        'is_reviewed',       // ⭐ Trạng thái đã đánh giá
        'rating',            // 🌟 Số sao đánh giá
        'review_note'        // 📝 Ghi chú đánh giá
    ];

    /**
     * 📝 Thêm đơn hàng (kiểm tra số dư, trừ số dư & áp dụng voucher nếu có)
     */
    public static function insertOrder($userId, $productId, $voucherCode = null)
    {
        return DB::transaction(function () use ($userId, $productId, $voucherCode) {
            $user = User::findOrFail($userId);
            $product = Product::findOrFail($productId);
            $store = User::findOrFail($product->UserID);
            $originalPrice = $product->price;
            $discountPrice = 0;
            $discount = 0;
            $finalPrice = 0;

            $existingOrder = self::where('user_id', $userId)
                ->where('product_id', $productId)
                ->first();

            if ($existingOrder) {
                throw new \Exception('⚠️ Bạn đã mua sản phẩm này trước đó.');
            }

            if( $store->id == $user->id){
                throw new \Exception('⚠️ Bạn không thể mua sản phẩm từ chính mình');
            }

            if ($voucherCode) {
                $voucher = Voucher::where('code', $voucherCode)->first();
                if ($voucher && $voucher->isValid()) {
                    $discountPrice = ($originalPrice * $voucher->discount) / 100;
                    $discount = $voucher->discount;
                    $finalPrice = $originalPrice - $discountPrice;

                    if (!self::checkUserBalance($user, $finalPrice)) {
                        throw new \Exception('❌ Số dư tài khoản không đủ.');
                    } else {
                        $voucher->useVoucher();
                    }
                }
            }

            // 💳 Trừ số dư người dùng mua
            $user->decrement('balance', $finalPrice);

            // ➕ Cộng số dư và income cho người bán (store)
            $store->increment('balance', $finalPrice);
            $store->increment('income', $finalPrice);
            $store->increment('transaction', $finalPrice);
            $store->product_sell += 1;
            $store->save();

            // ➕ Cộng 1 sản phẩm bán được và tăng views cho sản phẩm
            $product->views += 1;
            $product->downloads += 1;


            $product->save();

            return self::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'id_store' => $product->UserID,
                'download_path' => $product->link,
                'original_price' => $originalPrice,
                'discount_price' => $discountPrice,
                'discount' => $discount,
                'final_price' => $finalPrice,
            ]);
        });
    }

    /**
     * 🔍 Lấy thông tin sản phẩm
     */
    public function getProductInfo()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }


    /**
     * ⭐ Kiểm tra xem đã đánh giá chưa
     */
    public function hasReviewed()
    {
        return $this->is_reviewed;
    }


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getReviewsAttribute($value)
    {
        $reviews = json_decode($value, true) ?? [];
        return is_array($reviews) ? $reviews : [];
    }

    /**
     * 🎟️ Kiểm tra và áp dụng voucher
     */
    public static function applyVoucher($code, $price)
    {
        $voucher = Voucher::where('code', $code)->first();
        if ($voucher && $voucher->isValid()) {
            $voucher->useVoucher();
            return $price - ($price * $voucher->discount / 100);
        }
        return $price;
    }

    /**
     * 💰 Kiểm tra số dư tài khoản
     */
    public static function checkUserBalance(User $user, $amount)
    {
        return $user->balance >= $amount;
    }
}