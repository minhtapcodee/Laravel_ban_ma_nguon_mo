<?php

namespace App\Http\Controllers\client\profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\client\profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Product;

class UploadController extends Controller
{
    public function view()
    {
        return view('client.profile.upload');
    }

    public function post(profile\UploadRequest $request)
    {
        // Lấy toàn bộ dữ liệu từ request
        $data = $request->validated();

        // Tạo sản phẩm mới trong database
        $product = Product::create([
            'UserID'               => auth()->id(), // Giả sử user đăng nhập
            'title'                 => $data['title'],
            'category'              => $data['category'],
            'type'                  => $data['type'],
            'link'                  => $data['link'] ?? null,
            'demo'                  => $data['demo'] ?? null,
            'price'                 => $data['price'] ?? 0,
            'short_description'     => $data['short_description'] ?? null,
            'commitment'            => $data['commitment'] ?? null,
            'detailed_description'  => $data['detailed_description'] ?? null,
            'installation_guide'    => $data['installation_guide'] ?? null,
            'cover_image'           => $data['thumbnail'], // Lưu ảnh đại diện
            'extra_images'          => $data['subImage'] ?? [], // Lưu danh sách ảnh phụ (JSON)
        ]);

        return response()->json([
            'status' => "success",
            'message'   => 'Sản phẩm đã được tải lên thành công!',
        ], 201);
    }

    public function delete($id)
    {
        $get = Product::where('id', $id)
            ->where('UserID', auth()->id())
            ->firstOrFail();

        if (!$get) {
            return response()->json([
                'status' => "error",
                'message' => 'Sản phẩm không tồn tại',
            ], 401);
        } else {
            $get->delete();
            return response()->json([
                'status' => "success",
                'message' => 'Xóa sản phẩm thành công',
                'redirect' => 'RELOAD'
            ], 200);
        }
    }
}
