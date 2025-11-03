<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function create(Request $request)
    {
        $amount = $request->input('amount');

        $response = Http::withHeaders([
            'x-client-id' => env('PAYOS_CLIENT_ID'),
            'x-api-key'   => env('PAYOS_API_KEY'),
        ])->post('https://api-merchant.payos.vn/v2/payment-requests', [
            'orderCode'   => time(),
            'amount'      => (int)$amount,
            // 'description' => 'Nap tien user ' . auth()->id(),
            'returnUrl'   => route('payment.success'),
            'cancelUrl'   => route('payment.cancel'),
        ]);

        $data = $response->json();

        // Debug log để xem PayOS trả về gì
        // \Log::info('PayOS response:', $data);

        if (isset($data['data']['checkoutUrl'])) {
            // ✅ redirect sang PayOS thật
            return redirect()->away($data['data']['checkoutUrl']);
        }

        // ❌ Nếu API lỗi thì dùng link giả lập
        return redirect()->away('https://pay.payos.vn/web/81e0ae665f19407c9a8049c11e658dbd')
            ->with('warning', 'API lỗi, đang dùng link demo');
    }


    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('x-signature');
        $secret = env('PAYOS_WEBHOOK_SECRET');

        $check = hash_hmac('sha256', $payload, $secret);

        if (!hash_equals($check, $signature)) {
            return response()->json(['message' => 'Invalid signature'], 400);
        }

        $data = json_decode($payload, true);
        Log::info('Webhook PayOS:', $data);

        // TODO: cập nhật trạng thái đơn hàng ở đây
        return response()->json(['message' => 'ok']);
    }
}