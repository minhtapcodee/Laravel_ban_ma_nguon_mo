<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Transaction;

class WebhookController extends Controller
{
    public function sepay(Request $request)
    {
        Log::info("Webhook từ Sepay:", $request->all());

        $data = $request->all();

        // Parse email từ content (chỉ Gmail)
        $email = null;
        if (!empty($data['content'])) {
            // Ví dụ: "CT DEN:123 SEVQRanhminhtiktoker1gmailcom"
            if (preg_match('/SEVQR(\w+)/', $data['content'], $matches)) {
                $raw = $matches[1]; // "anhminhtiktoker1gmailcom"

                // Tách trước "gmailcom"
                if (preg_match('/(.*)gmailcom$/', $raw, $m)) {
                    $email = $m[1] . '@gmail.com';
                }
            }
        }

        Transaction::create([
            'sepay_id'        => $data['id'],
            'gateway'         => $data['gateway'] ?? null,
            'transaction_date' => $data['transactionDate'] ?? null,
            'account_number'  => $data['accountNumber'] ?? null,
            'sub_account'     => $data['subAccount'] ?? null,
            'code'            => $data['code'] ?? null,
            'content'         => $data['content'] ?? null,
            'transfer_type'   => $data['transferType'] ?? null,
            'description'     => $data['description'] ?? null,
            'transfer_amount' => $data['transferAmount'] ?? null,
            'reference_code'  => $data['referenceCode'] ?? null,
            'accumulated'     => $data['accumulated'] ?? null,
            'email'           => $email,
        ]);

        return response()->json(['status' => 'ok']);
    }
}
