<?php

namespace App\Http\Controllers\client\profile\product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\client\profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Product;

class EditController extends Controller
{
    public function view($id){
        $get = Product::find($id);

        if (!$get) {
            return redirect()->route('profile.product.list');
        }
        
        return view('client.profile.product.edit',compact('get'));
    }


    public function post(profile\UploadRequest $request, $id)
    {
        // Lấy toàn bộ dữ liệu từ request
        $data = $request->validated();
    
        // Tìm sản phẩm theo ID và UserID để đảm bảo quyền chỉnh sửa
        $product = Product::where('id', $id)
                          ->where('UserID', auth()->id())
                          ->firstOrFail();
    
        // Cập nhật thông tin sản phẩm
        $product->update([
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
            'cover_image'           => $data['thumbnail'], // Cập nhật ảnh đại diện
            'extra_images'          => $data['subImage'] ?? [], // Cập nhật danh sách ảnh phụ (JSON)
            'status'                => "pending"
        ]);
    
        return response()->json([
            'status'    => "success",
            'message'   => 'Sản phẩm đã được cập nhật thành công!',
        ], 200);
    }    

}
