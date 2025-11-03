<?php

namespace App\Http\Controllers\admin\product;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Models\Product;
use App\Http\Requests\admin\account\EditRequest;

class ActionController extends Controller
{
    
    public function updateStatus($id, string $status): JsonResponse
    {
        if (!filter_var($id, FILTER_VALIDATE_INT)) {
            return response()->json([
                'status' => 'error',
                'message' => 'ID không hợp lệ',
            ], 400);
        }
    
        $product = Product::where(['id' => $id])->first();
    
        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sản phẩm không tồn tại hoặc đã được xử lý',
            ], 404);
        }
    
        $product->update(['status' => $status]);
    
        return response()->json([
            'status' => 'success',
            'message' => 'Cập nhật trạng thái thành công!',
            'redirect' => 'RELOAD'
        ]);
    }
    
    public function cancel($id): JsonResponse
    {
        return $this->updateStatus($id, 'cancel');
    }

    public function done($id): JsonResponse
    {
        return $this->updateStatus($id, 'active');
    }

}