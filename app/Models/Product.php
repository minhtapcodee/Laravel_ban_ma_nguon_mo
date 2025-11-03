<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Product extends Model
{
    use HasFactory;

    protected $table = 'product';
    protected $primaryKey = 'id';

    protected $fillable = [
        'UserID',
        'title',
        'cover_image',
        'extra_images',
        'category',
        'type',
        'demo',
        'link',
        'price',
        'short_description',
        'commitment',
        'detailed_description',
        'installation_guide',
        'downloads',
        'views',
        'rating_count',
        'reviews',
        'status'
    ];

    protected $casts = [
        'extra_images' => 'array', // Ép kiểu JSON thành mảng PHP
        'reviews' => 'array', // Ép kiểu JSON thành mảng PHP
    ];

    // Lấy thời gian đăng dưới dạng "2 giờ trước"
    public function getTimeSinceCreatedAttribute()
    {
        return Carbon::parse($this->created_at)->diffForHumans();
    }

    // Thêm đánh giá mới vào JSON reviews
    public function addReview($userId, $rating, $note)
    {
        $reviews = $this->reviews ?? []; // Lấy danh sách đánh giá hiện có
        $reviews[] = [
            'UserID' => $userId,
            'rating' => $rating,
            'note' => $note,
            'created_at' => now()->toDateTimeString(),
        ];
        $this->reviews = $reviews;
        $this->rating_count = count($reviews);
        $this->save();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'UserID');
    }
    public function scopeFree($query)
    {
        return $query->where('status', 'active')->where('price', 0);
    }
    
}

// Cách Thêm Đánh Giá
// $product = Product::find($productId);
// $product->addReview(auth()->id(), 5, "Sản phẩm rất tuyệt!");

// 4. Hiển Thị Đánh Giá Trong Blade
// @foreach ($product->reviews as $review)
//     <div class="p-3 border-b">
//         <p class="text-gray-800 font-semibold">
//             Người dùng ID: {{ $review['UserID'] }} 
//             - ⭐ {{ $review['rating'] }}/5
//         </p>
//         <p class="text-gray-600">{{ $review['note'] }}</p>
//         <p class="text-gray-400 text-sm">{{ $review['created_at'] }}</p>
//     </div>
// @endforeach