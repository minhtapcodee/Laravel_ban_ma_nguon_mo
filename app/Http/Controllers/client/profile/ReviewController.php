<?php

namespace App\Http\Controllers\client\profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\client\profile\ReviewRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Product;
use App\Models\Orders;

class ReviewController extends Controller
{
    public function action(ReviewRequest $request, $id): JsonResponse
    {
        $order = Orders::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        // 🚫 Nếu không tìm thấy đơn hàng
        if (!$order) {
            return response()->json([
                'status'  => 'error',
                'message' => '❌ Không tìm thấy đơn hàng hoặc bạn không có quyền đánh giá.',
            ], 404);
        }

        // ⭐ Kiểm tra xem đơn hàng đã được đánh giá chưa
        if ($order->is_reviewed) {
            return response()->json([
                'status'  => 'error',
                'message' => '🌟 Đơn hàng đã được đánh giá trước đó.',
            ], 400);
        }

        // 🏆 Lấy thông tin sản phẩm hiện tại
        $product = Product::find($order->product_id);

        // 📊 Tính toán đánh giá
        $totalRatings = Orders::where('product_id', $order->product_id)
            ->where('is_reviewed', true)
            ->sum('rating');
        $ratingCount = Orders::where('product_id', $order->product_id)
            ->where('is_reviewed', true)
            ->count();

        $R = $ratingCount > 0 ? $totalRatings / $ratingCount : 0;
        $m = 10; // 🎯 Ngưỡng tối thiểu đánh giá đáng tin cậy
        $C = $globalAverage ?? 4; // ⭐ Nếu không có dữ liệu, mặc định là 4 sao

        // 💡 Cập nhật thông tin sản phẩm
        $product->reviews = round((($ratingCount * $R) + ($m * $C)) / ($ratingCount + $m), 1);
        $product->rating_count += 1;
        $product->save(); // 💾 Lưu lại thông tin
        $product->update();


        // 💾 Cập nhật đánh giá
        $order->update([
            'rating'      => $request->rating,
            'review_note' => $request->note,
            'is_reviewed' => true,
        ]);

        return response()->json([
            'status'  => 'success',
            'redirect' => 'RELOAD',
            'message' => '🎉 Đánh giá của bạn đã được lưu thành công.',
        ], 200);
    }
}
