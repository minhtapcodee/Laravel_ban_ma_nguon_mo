<?php

namespace App\Http\Controllers\admin\bank;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bank;
use App\Http\Requests\admin\bank\AddRequest;
use Illuminate\Http\JsonResponse;

class AddController extends Controller
{
    public function view()
    {
        return view('admin.bank.add');
    }

    public function post(AddRequest $request): JsonResponse
    {
        $data = $request->validated();

        Bank::create([
            'name' => $data['name'],
            'code' => $data['code'],
            'account_number' => $data['account_number'],
            'account_name' => $data['account_name'],
            'address' => $data['address'],
            'note' => $data['note'],
            'status' => $data['status'],
        ]);


        return response()->json([
            'status' => "success",
            'message' => 'Thêm ngân hàng thành công.',
        ], 201);
    }
}
