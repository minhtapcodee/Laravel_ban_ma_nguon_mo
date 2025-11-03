<?php

namespace App\Http\Controllers\admin\ticket;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Models\Ticket;
use App\Http\Requests\admin\account\EditRequest;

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
    
        $Ticket = Ticket::where(['id' => $id, 'status' => 'pending'])->first();
    
        if (!$Ticket) {
            return response()->json([
                'status' => 'error',
                'message' => 'Yêu cầu hỗ trợ không tồn tại hoặc đã được xử lý',
            ], 404);
        }
    
        $Ticket->update(['status' => $status]);
    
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

}
