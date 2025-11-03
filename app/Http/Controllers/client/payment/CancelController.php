<?php

namespace App\Http\Controllers\client\payment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CancelController extends Controller
{
    public function view(Request $request)
    {
        $orderCode = $request->get('orderCode');
        $message = $request->get('message', 'Giao dịch đã bị hủy');

        return view('client.payment.cancel', compact('orderCode', 'message'));
    }
}