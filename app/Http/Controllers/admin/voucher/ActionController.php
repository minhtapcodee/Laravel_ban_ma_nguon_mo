<?php

namespace App\Http\Controllers\admin\voucher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Voucher;
use App\Http\Requests\admin\Voucher\EditRequest;
use Illuminate\Http\JsonResponse;

class ActionController extends Controller
{
    public function edit($id)
    {
        $get = Voucher::find($id);

        if (!$get) {
            return redirect()->route('admin.voucher.list');
        }

        return view('admin.voucher.edit', compact('get'));
    }

    public function delete($id)
    {
        $get = Voucher::find($id);
        if (!$get) {
            return response()->json([
                'status' => "error",
                'message' => 'Voucher không tồn tại',
            ], 401);
        } else {
            $get->delete();
            return response()->json([
                'status' => "success",
                'message' => 'Xóa voucher thành công',
                'redirect' => 'RELOAD'
            ], 200);
        }
    }

    public function edit_post($id, EditRequest $request): JsonResponse
    {
        $get = Voucher::find($id);
        
        if (!$get) {
            return response()->json([
                'status' => "error",
                'message' => 'Voucher không tồn tại',
            ], 401);
        }

        $get->code = $request->code;
        $get->discount = $request->discount;
        $get->expires_at = $request->expires_at;
        $get->max_uses = $request->max_uses;

        $get->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Voucher updated successfully!',
        ]);
    }
}
