<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'avatar',
        'fullname',
        'phone',
        'email',
        'password',
        'followers', // Người theo dõi mình
        'following', // Người mình theo dõi
        'product_upload',
        'product_sell',
        'product_saved', // Sản phẩm đã lưu
        'income',        // Thu nhập
        'transaction',   // Tổng giao dịch
        'balance',
        'verify', // Trạng thái xác minh
        'role',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'product_saved'     => 'array',
            'followers'         => 'array',
            'following'         => 'array',
        ];
    }

    public function savedProducts()
    {
        return Product::whereIn('id', $this->product_saved ?? [])->get();
    }


    /**
     * Thêm sản phẩm vào danh sách đã lưu
     */
    public function saveProduct(int $productId): void
    {
        $savedProducts = $this->product_saved ?? [];

        if (! in_array($productId, $savedProducts)) {
            $savedProducts[] = $productId;
            $this->update(['product_saved' => $savedProducts]);
        }
    }

    /**
     * Xóa sản phẩm khỏi danh sách đã lưu
     */
    public function removeSavedProduct(int $productId): void
    {
        $savedProducts = $this->product_saved ?? [];

        if (($key = array_search($productId, $savedProducts)) !== false) {
            unset($savedProducts[$key]);
            $this->update(['product_saved' => array_values($savedProducts)]);
        }
    }

    public function hasSavedProduct(int $productId): bool
    {
        return in_array($productId, $this->product_saved ?? []);
    }

    public function getTimeSinceJoinedAttribute()
    {
        return Carbon::parse($this->created_at)->diffForHumans();
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'UserID');
    }

    // Lấy số lượng sản phẩm có status = 'active'
    public function getProductUploadAttribute()
    {
        return $this->products()->where('status', 'active')->count();
    }

    /**
     * Theo dõi một người dùng
     */
    public function follow(int $followUserId): void
    {
        if ($this->id === $followUserId) {
            return; // Không thể tự theo dõi chính mình
        }

        $following = $this->following ?? [];
        if (! in_array($followUserId, $following)) {
            $following[] = $followUserId;
            $this->update(['following' => $following]);
        }

        $followedUser = self::find($followUserId);
        if ($followedUser) {
            $followers = $followedUser->followers ?? [];
            if (! in_array($this->id, $followers)) {
                $followers[] = $this->id;
                $followedUser->update(['followers' => $followers]);
            }
        }
    }

    /**
     * Bỏ theo dõi một người dùng
     */
    public function unfollow(int $followUserId): void
    {
        $following = $this->following ?? [];
        if (($key = array_search($followUserId, $following)) !== false) {
            unset($following[$key]);
            $this->update(['following' => array_values($following)]);
        }

        $followedUser = self::find($followUserId);
        if ($followedUser) {
            $followers = $followedUser->followers ?? [];
            if (($key = array_search($this->id, $followers)) !== false) {
                unset($followers[$key]);
                $followedUser->update(['followers' => array_values($followers)]);
            }
        }
    }

    /**
     * Kiểm tra có đang theo dõi ai đó không
     */
    public function isFollowing(int $userId): bool
    {
        return in_array($userId, $this->following ?? []);
    }

    /**
     * Kiểm tra có đang được ai đó theo dõi không
     */
    public function isFollowedBy(int $userId): bool
    {
        return in_array($userId, $this->followers ?? []);
    }
}



// public function saveProduct($productId)
// {
//     $user = auth()->user();
//     $user->saveProduct($productId);

//     return response()->json(['message' => 'Sản phẩm đã được lưu'], 200);
// }

// public function removeSavedProduct($productId)
// {
//     $user = auth()->user();
//     $user->removeSavedProduct($productId);

//     return response()->json(['message' => 'Sản phẩm đã được xóa khỏi danh sách lưu'], 200);
// }

// @foreach($savedProducts as $product)
//     <div>
//         <h3>{{ $product->name }}</h3>
//         <p>Giá: {{ $product->price }}</p>
//         <button onclick="removeSavedProduct({{ $product->id }})">Xóa</button>
//     </div>
// @endforeach