<?php

namespace App\Http\Controllers\admin\account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\admin\account\EditRequest;
use Illuminate\Http\JsonResponse;

class ActionController extends Controller
{
    public function edit($id)
    {
        $get = User::find($id);
        if (!$get) {
            return redirect()->route('admin.bank.list');
        }
        
        return view('admin.account.edit', compact('get'));
    }

    public function delete($id)
    {
        $get = User::find($id);

        if (!$get) {
            return response()->json([
                'status' => "error",
                'message' => 'Tài khoản không tồn tại',
            ], 401);
        } else {
            $get->delete();
            return response()->json([
                'status' => "success",
                'message' => 'Xóa tài khoản thành công',
                'redirect' => 'RELOAD'
            ], 200);
        }
    }

    public function edit_post($id, EditRequest $request): JsonResponse
    {
        $get = User::find($id);

        if (!$get) {
            return response()->json([
                'status' => "error",
                'message' => 'Tài khoản không tồn tại',
            ], 401);
        } 

        $get->fullname = $request->fullname;
        $get->balance = $request->balance;
        $get->phone = $request->phone;
        $get->email = $request->email;
        $get->status = $request->status;
        $get->role = $request->role;

        $get->save();

        return response()->json([
            'status' => 'success',
            'message' => 'User updated successfully!',
        ]);
    }
}
