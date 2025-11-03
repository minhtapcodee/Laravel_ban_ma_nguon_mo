<?php

namespace App\Http\Controllers\client\payment;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class SepayController extends Controller
{
    public function test()
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.sepay.api_key'),
            'Accept' => 'application/json',
        ])->get(config('services.sepay.base_url') . '/bankaccount');

        if ($response->failed()) {
            return response()->json([
                'status' => 'error',
                'message' => $response->body()
            ]);
        }

        return $response->json();
    }
}
