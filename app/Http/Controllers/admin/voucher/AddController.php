<?php

namespace App\Http\Controllers\admin\voucher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Voucher;
use App\Http\Requests\admin\voucher\AddRequest;
use Illuminate\Http\JsonResponse;

class AddController extends Controller
{
    public function view()
    {
        return view('admin.voucher.add');
    }

    public function post(AddRequest $request):JsonResponse{
        $data = $request->validated();

        Voucher::create([
            'code' => $data['code'],
            'discount' => $data['discount'],
            'expires_at' => $data['expires_at'],
            'max_uses' => $data['max_uses'],
        ]);


        return response()->json([
            'status' => "success",
            'message' => 'Thêm mã giảm giá thành công.',
        ], 201);
    }

}
