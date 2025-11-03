<?php

namespace App\Http\Controllers\admin\bank;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bank;
use App\Http\Requests\admin\bank\EditRequest;
use Illuminate\Http\JsonResponse;

class ActionController extends Controller
{
    public function edit($id)
    {
        $get = Bank::find($id);

        if (!$get) {
            return redirect()->route('admin.bank.list');
        }

        return view('admin.bank.edit', compact('get'));
    }

    public function delete($id)
    {
        $get = Bank::find($id);
        if (!$get) {
            return response()->json([
                'status' => "error",
                'message' => 'Ngân hàng không tồn tại',
            ], 401);
        } else {
            $get->delete();
            return response()->json([
                'status' => "success",
                'message' => 'Xóa ngân hàng thành công',
                'redirect' => 'RELOAD'
            ], 200);
        }
    }

    public function edit_post($id, EditRequest $request): JsonResponse
    {
        $get = Bank::find($id);

        if (!$get) {
            return response()->json([
                'status' => "error",
                'message' => 'Ngân hàng không tồn tại',
            ], 401);
        }

        $get->name = $request->name;
        $get->account_name = $request->account_name;
        $get->account_number = $request->account_number;
        $get->address = $request->address;
        $get->status = $request->status;
        $get->note = $request->note;

        $get->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Bank updated successfully!',
        ]);
    }
}
