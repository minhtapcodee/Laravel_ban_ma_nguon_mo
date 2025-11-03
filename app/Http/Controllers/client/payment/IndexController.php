<?php

namespace App\Http\Controllers\client\payment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\Bank;


class IndexController extends Controller
{
    public function view()
    {
        $bank = Bank::all();
        return view('client.payment.index', compact('bank'));
    }

    public function createPayment(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1000',
        ]);

        $amount = (int) $request->amount;

        // Lấy config PayOS
        $clientId = config('services.payos.client_id');
        $apiKey   = config('services.payos.api_key');

        // Gọi API PayOS
        $response = Http::withHeaders([
            'x-client-id' => $clientId,
            'x-api-key'   => $apiKey,
            'Content-Type' => 'application/json',
        ])->post('https://api-merchant.payos.vn/v2/payment-requests', [
            'amount' => $amount,
            'currency' => 'VND',
            'description' => 'Nạp tiền vào tài khoản user ID ' . Auth::id(),
            'orderCode' => 'USER' . Auth::id() . time(),
            'returnUrl' => config('services.payos.return_url'),
            'cancelUrl' => config('services.payos.cancel_url'),
        ]);

        if ($response->failed()) {
            return back()->with('error', 'Không thể tạo giao dịch: ' . $response->body());
        }

        $data = $response->json();
        $paymentUrl = $data['data']['checkoutUrl'] ?? null;

        if (!$paymentUrl) {
            return back()->with('error', 'API không trả về checkoutUrl');
        }

        // Hiện tại chỉ mở PayOS page thôi
        return redirect()->away($paymentUrl);
    }
}
