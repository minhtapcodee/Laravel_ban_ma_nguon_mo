<?php

namespace App\Http\Controllers\client\profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\client\profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Ticket;

class TicketController extends Controller
{
    public function view(){
        return view('client.profile.ticket');
    }

    public function post(profile\TicketRequest $request): JsonResponse
    {
        $userId = Auth::user()->id;
        $today = now()->toDateString();
    
        // Kiểm tra số lượng yêu cầu hỗ trợ đang xử lý trong ngày
        $pendingTicketCountToday = Ticket::where('UserID', $userId)
            ->whereDate('created_at', $today)
            ->where('status', 'pending')
            ->count();
    
        if ($pendingTicketCountToday >= 5) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bạn chỉ có thể có tối đa 5 yêu cầu hỗ trợ đang xử lý trong một ngày. Vui lòng đợi trước khi gửi yêu cầu mới.',
            ], 401);
        }
    
        $title = $request->input('title');
        $contact = $request->input('contact');
        $content = $request->input('content');
    
        $ticket = Ticket::create([
            'UserID' => $userId,
            'title' => $title,
            'contact' => $contact,
            'content' => $content,
            'status' => 'pending',
        ]);
    
        return response()->json([
            'status' => 'success',
            'message' => 'Yêu cầu hỗ trợ đã được gửi thành công.',
            'redirect' => 'RELOAD'
        ], 201);
    }
}
