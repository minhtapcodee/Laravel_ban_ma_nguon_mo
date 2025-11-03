<?php

namespace App\Http\Controllers\client\profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\client\profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Withdraw;

class WithdrawController extends Controller
{
    public function view(){
        return view('client.profile.withdraw');
    }

    public function post(profile\WithdrawRequest $request): JsonResponse
    {
        $user = Auth::user();
        $userId = $user->id;
    
        // Kiểm tra xem người dùng có yêu cầu rút tiền đang chờ xử lý không
        $existingWithdraw = Withdraw::where([
            'UserID' => $userId,
            'status' => 'pending',
        ])->exists();
    
        // Kiểm tra số dư tài khoản
        if ($user->balance < $request->balance) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tài khoản không đủ số dư để rút.',
            ], 401);
        }
    
        if ($existingWithdraw) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bạn đã có một yêu cầu rút tiền đang xử lý. Vui lòng đợi trước khi gửi yêu cầu mới.',
            ], 401);
        }
    
        // Lấy thông tin từ request
        $fullname = $request->input('fullname');
        $bank = $request->input('bank');
        $account = $request->input('account');
        $balance = $request->input('balance');
        $note = $request->input('note');
    
        // Tạo yêu cầu rút tiền
        $withdraw = Withdraw::create([
            'UserID' => $userId,
            'fullname' => $fullname,
            'bank' => $bank,
            'account' => $account,
            'balance' => $balance,
            'note' => $note,
            'status' => 'pending',
        ]);
    
        // Cập nhật số dư của user
        $user->balance -= $balance;
        $user->save();
    
        return response()->json([
            'status' => 'success',
            'message' => 'Yêu cầu rút tiền đã được gửi thành công.',
            'redirect' => 'RELOAD'
        ], 201);
    }
    

}
