<?php

namespace App\Http\Controllers\client\report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\client\product\ReportRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Product;
use App\Models\Report;

class ProductController extends Controller
{

    public function post($id,ReportRequest $request): JsonResponse
    {
        $userId = Auth::user()->id;    
        $check = Product::find($id);
        $content = $request->input('content');
    
        Report::create([
            'UserID' => $userId,
            'title'=>'Báo vi phạm bản quyền',
            'StoreID' => $check->UserID,
            'ProductID' => $check->id,
            'content' => $content,
        ]);
    
        return response()->json([
            'status' => 'success',
            'message' => 'Báo vi phạm bản quyền đã được gửi thành công.',
        ], 201);
    }
}