<?php

namespace App\Http\Controllers\admin\withdraw;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\Withdraw;
use App\Models\User;

class ActionController extends Controller
{
    public function updateStatus($id, string $status): JsonResponse
    {
        if (!filter_var($id, FILTER_VALIDATE_INT)) {
            return response()->json([
                'status' => 'error',
                'message' => 'ID không hợp lệ',
            ], 400);
        }

        $withdraw = Withdraw::where(['id' => $id, 'status' => 'pending'])->first();

        if (!$withdraw) {
            return response()->json([
                'status' => 'error',
                'message' => 'Yêu cầu rút tiền không tồn tại hoặc đã được xử lý',
            ], 404);
        }

        // Nếu là cancel, cộng lại số tiền vào tài khoản user
        if ($status === 'cancel') {
            $user = User::find($withdraw->UserID);
            if ($user) {
                $user->money += $withdraw->balance;
                $user->save();
            }
        }

        // Cập nhật trạng thái rút tiền
        $withdraw->update(['status' => $status]);

        return response()->json([
            'status' => 'success',
            'message' => 'Cập nhật trạng thái thành công!',
            'redirect' => 'RELOAD'
        ]);
    }

    public function done($id): JsonResponse
    {
        return $this->updateStatus($id, 'success');
    }

    public function cancel($id): JsonResponse
    {
        return $this->updateStatus($id, 'cancel');
    }
}
