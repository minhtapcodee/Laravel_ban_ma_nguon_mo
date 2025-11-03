<?php
namespace App\Http\Controllers\client\voucher;

use App\Http\Controllers\Controller;
use App\Http\Requests\client\voucher\CheckRequest;
use App\Models\Voucher;

class CheckController extends Controller
{

    public function post(CheckRequest $request)
    {
        $voucher = Voucher::where('code', $request->code)->first();
    
        if ($voucher) {
            if ($voucher->isValid()) {
                return response()->json([
                    'status' => 'success',
                    'sales'=>$voucher->discount,
                    'message' => 'Voucher được sử dụng!',
                ], 200);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Voucher đã hết hạn hoặc đạt giới hạn sử dụng!',
                ], 400);
            }
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Voucher không tồn tại!',
            ], 404);
        }
    }
    

}