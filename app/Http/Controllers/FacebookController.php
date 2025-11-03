<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FacebookController extends Controller
{
    // Bước 1: Redirect đến Facebook
    public function redirect()
    {
        return Socialite::driver('facebook')->redirect();
    }

    // Bước 2: Facebook callback trả về
    public function callback()
    {
        try {
            $facebookUser = Socialite::driver('facebook')->stateless()->user();

            // Tìm hoặc tạo mới user
            $user = User::updateOrCreate(
                ['email' => $facebookUser->getEmail()],
                [
                    'fullname'   => $facebookUser->getName(),
                    'facebook_id' => $facebookUser->getId(),
                    'avatar'     => $facebookUser->getAvatar(),
                ]
            );

            // Login user
            Auth::login($user);

            return redirect()->intended('/');
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Đăng nhập Facebook thất bại!');
        }
    }
}
