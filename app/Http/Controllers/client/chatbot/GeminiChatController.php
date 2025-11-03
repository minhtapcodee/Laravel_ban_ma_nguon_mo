<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiChatController extends Controller
{
    private const GEMINI_API_URL = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent';
    private const HEADERS = [
        'Content-Type' => 'application/json',
        'X-goog-api-key' => null,
    ];

    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
        ]);

        $apiKey = env('GEMINI_API_KEY');
        $headers = self::HEADERS;
        $headers['X-goog-api-key'] = $apiKey;

        try {
            $response = Http::withHeaders($headers)->post(self::GEMINI_API_URL, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $request->input('message')]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $reply = $this->extractReply($response->json());
                return response()->json(['gemini' => $reply]);
            }

            $this->logError($response);
            return response()->json([
                'error' => 'Không thể lấy phản hồi từ Gemini API',
                'status' => $response->status(),
                'details' => json_decode($response->body(), true) ?: $response->body()
            ], 500);
        } catch (\Exception $e) {
            Log::error('GeminiChatController exception', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Lỗi hệ thống'], 500);
        }
    }

    private function extractReply(array $data): string
    {
        return data_get($data, 'candidates.0.content.parts.0.text', 'Không có phản hồi.');
    }

    private function logError($response): void
    {
        Log::error('Gemini API error', [
            'status' => $response->status(),
            'body' => is_string($response->body()) ? $response->body() : json_encode($response->body())
        ]);
    }
}
