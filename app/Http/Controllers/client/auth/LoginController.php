<?php
namespace App\Http\Controllers\client\auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\client\auth\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function view()
    {
        return view('client.auth.login');
    }

    public function action(LoginRequest $request): JsonResponse
    {
        $credentials = [
            'phone'    => preg_replace('/\s+/', '', preg_replace('/^\+84/', '0', $request->phone)),
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            return response()->json([
                'status'   => "success",
                'message'  => 'Đăng nhập thành công.',
                'redirect' => '/',
            ], 200);
        } else {
            return response()->json([
                'status'  => "error",
                'message' => 'Tài khoản hoặc mật khẩu không chính xác',
            ], 401);
        }
    }

    public function destroy()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
