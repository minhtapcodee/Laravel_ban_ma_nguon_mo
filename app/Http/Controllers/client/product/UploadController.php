<?php

namespace App\Http\Controllers\Client\Product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,jpg,png,gif,webp|max:4096',
        ]);

        // Lưu file vào storage/app/public/uploads/2025/08/21/filename.jpg
        $path = $request->file('image')->store('uploads/' . now()->format('Y/m/d'), 'public');

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        // Lấy URL công khai
        $url = $disk->url($path); // -> http://domain.com/storage/uploads/...

        return response()->json([
            'success' => true,
            'url'     => $url,
            'path'    => $path,
        ]);
    }
    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
        ]);

        $user = auth()->user();

        // Xóa avatar cũ nếu có
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Lưu avatar mới
        $path = $request->file('avatar')->store('avatars/' . now()->format('Y/m/d'), 'public');
        $url = Storage::disk('public')->url($path);

        // Cập nhật DB
        $user->avatar = $path;
        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Cập nhật ảnh đại diện thành công.',
            'url' => $url
        ]);
    }
}
