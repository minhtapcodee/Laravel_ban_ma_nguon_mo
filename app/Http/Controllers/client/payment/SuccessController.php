<?php

namespace App\Http\Controllers\client\payment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuccessController extends Controller
{
    public function view(Request $request)
    {
        $orderCode = $request->get('orderCode');

        if (!$orderCode) {
            return redirect()->route('payment.index')->with('error', 'Không tìm thấy thông tin giao dịch.');
        }

        // Tìm transaction (nếu có model Transaction)
        $transaction = null;
        if (class_exists(\App\Models\Transaction::class)) {
            $transaction = \App\Models\Transaction::where('order_code', $orderCode)
                ->where('user_id', Auth::id())
                ->with('bank')
                ->first();
        }

        return view('client.payment.success', compact('transaction', 'orderCode'));
    }
}