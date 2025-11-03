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

class StoreController extends Controller
{

    public function post($id,ReportRequest $request): JsonResponse
    {
        $userId = Auth::user()->id;    
        $check = Product::find($id);
        $content = $request->input('content');
    
        Report::create([
            'UserID' => $userId,
            'title'=>'Báo lỗi code',
            'StoreID' => $check->UserID,
            'ProductID' => $check->id,
            'content' => $content,
        ]);
    
        return response()->json([
            'status' => 'success',
            'message' => 'Báo lỗi code đã được gửi thành công.',
        ], 201);
    }
}