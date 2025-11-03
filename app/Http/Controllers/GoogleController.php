<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class GoogleController extends Controller
{
    /**
     * Bước 1: Chuyển hướng user sang Google Login
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Bước 2: Google redirect về callback -> xử lý user
     */
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            // Tìm hoặc tạo user
            $user = User::updateOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'fullname'  => $googleUser->getName(),
                    'google_id' => $googleUser->getId(),
                    'avatar'    => $googleUser->getAvatar(),
                    'password'  => bcrypt(uniqid()), // password random (không dùng để login)
                ]
            );

            // Đăng nhập user
            Auth::login($user);

            // Chuyển hướng về trang chủ hoặc dashboard
            return redirect()->intended('/');
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Đăng nhập Google thất bại! ' . $e->getMessage());
        }
    }
}
