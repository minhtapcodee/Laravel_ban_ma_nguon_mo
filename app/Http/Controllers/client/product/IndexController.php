<?php

namespace App\Http\Controllers\client\product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Orders;
use App\Http\Requests\client\product\OrdersRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class IndexController extends Controller
{
    public function view($id)
    {

        $get = Product::where('status', 'active')->where('id', $id)->first();

        if (!$get) {
            return redirect()->route('home');
        }

        $product = Product::where('status', 'active')->findOrFail($id);
        $product->increment('views');


        $perPage = 5; // 📄 Mặc định 5 đánh giá/trang

        $reviews = Orders::where('product_id', $id)
            ->whereNotNull('rating')
            ->where('is_reviewed', true)
            ->orderByDesc('updated_at')
            ->paginate($perPage);


        $latestProducts = Product::where('status', 'active')->where('type', $product->type)
            ->where('id', '!=', $id)
            ->limit(4)
            ->get();
        return view('client.product.view', compact('product', 'latestProducts', 'reviews'));
        $freeProducts = Product::where('status', 'active')
            ->where('price', 0)                     // chỉ free
            ->where('id', '!=', $id)                // loại trừ sp hiện tại
            ->where('type', $product->type)         // (tuỳ chọn) cùng loại
            ->orderBy('created_at', 'desc')         // mới nhất lên đầu
            ->with('user')                          // eager load user
            ->limit(4)
            ->get();
        return view('client.product.view', compact('product', 'latestProducts', 'reviews', 'freeProducts'));
    }


    public function loadMoreReviews(Request $request, $id)
    {
        $page = $request->input('page', 1);
        $reviews = Orders::orderByDesc('updated_at')->where('product_id', $id)
            ->paginate(5, ['*'], 'page', $page);

        $html = view('client.product.reviews', ['reviews' => $reviews])->render();

        return response()->json([
            'status' => 'success',
            'message' => 'Tải thêm đánh giá thành công.',
            'html' => $html,
            'hasMorePages' => $reviews->hasMorePages(),
            'nextPageUrl' => $reviews->nextPageUrl()
        ]);
    }

    /**
     * Lưu sản phẩm vào danh sách đã lưu của người dùng
     */
    public function save($id)
    {
        $product = Product::where('status', 'active')->find($id);

        // Kiểm tra sản phẩm tồn tại
        if (!$product) {
            return response()->json(['status' => 'error', 'message' => 'Sản phẩm không tồn tại.'], 404);
        }

        $user = Auth::user();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'Bạn cần đăng nhập để lưu sản phẩm.'], 401);
        }

        $user->saveProduct($id);
        return response()->json([
            'status' => 'success',
            'message' => 'Đã lưu sản phẩm thành công.',
            'redirect' => 'RELOAD'
        ]);
    }

    /**
     * Xóa sản phẩm khỏi danh sách đã lưu của người dùng
     */
    public function remove($id)
    {
        $product = Product::where('status', 'active')->find($id);

        // Kiểm tra sản phẩm tồn tại
        if (!$product) {
            return response()->json(['status' => 'error', 'message' => 'Sản phẩm không tồn tại.'], 404);
        }

        $user = Auth::user();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'Bạn cần đăng nhập để xóa sản phẩm.'], 401);
        }

        $user->removeSavedProduct($id);
        return response()->json([
            'status' => 'success',
            'message' => 'Đã xóa sản phẩm khỏi danh sách lưu.',
            'redirect' => 'RELOAD'
        ]);
    }


    public function buy(OrdersRequest $request, $id)
    {

        try {
            // Gọi hàm insertOrder từ model Order để tạo đơn hàng
            $order = Orders::insertOrder(
                Auth::user()->id,
                $id,
                $request->voucher
            );

            if ($order) {
                return response()->json([
                    'status'  => 'success',
                    'message' => 'Mua hàng thành công.',
                    'redirect' => route('profile.orders')

                ], 201);
            } else {
                return response()->json([
                    'status'  => 'success',
                    'message' => 'Mua hàng thất bại',
                ], 401);
            }
        } catch (\Exception $e) {
            // Xử lý lỗi (ví dụ: số dư không đủ, voucher không hợp lệ,...)
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
