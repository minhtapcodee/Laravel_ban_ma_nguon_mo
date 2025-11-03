<?php

namespace App\Http\Controllers\client\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\client\auth\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\Registered;

class RegisterController extends Controller
{
    public function view()
    {
        return view('client.auth.register');
    }



    public function action(RegisterRequest $request): JsonResponse
    {
        $user = User::create([
            'fullname' => $request->fullname,
            'email' => $request->email,
            'phone' => preg_replace('/\s+/', '', preg_replace('/^\+84/', '0', $request->phone)),
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        // 🔹 Gửi email xác minh
        event(new Registered($user));

        return response()->json([
            'status'   => "success",
            'message'  => 'Đăng ký thành công. Vui lòng xác minh email của bạn.',
            'redirect' => route('verification.notice'), // đưa về trang verify_email
        ], 201);
    }
}
