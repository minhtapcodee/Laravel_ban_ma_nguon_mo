<?php

namespace App\Http\Controllers\client\profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\client\profile;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class InfoController extends Controller
{
    public function view()
    {
        return view('client.profile.info');
    }

    public function change_avatar(profile\AvatarRequest $request): JsonResponse
    {
        $user = Auth::user();
        $user->avatar = $request->avatar;
        $user->save();

        return response()->json([
            'status'  => 'success',
            'message' => 'Avatar updated successfully!',
        ]);
    }

    public function change_info(profile\InfoRequest $request): JsonResponse
    {
        $user = Auth::user();
        $user->fullname = $request->fullname;
        $user->phone = preg_replace('/\s+/', '', preg_replace('/^\+84/', '0', $request->phone));
        $user->email = $request->email;

        $user->save();

        return response()->json([
            'status'  => 'success',
            'message' => 'Profile updated successfully!',
        ]);
    }

    public function change_password(profile\SecurityRequest $request): JsonResponse
    {
        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Mật khẩu hiện tại không chính xác!'
            ], 422);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'status'  => 'success',
            'message' => 'Cập nhật mật khẩu thành công!'
        ]);
    }
}
