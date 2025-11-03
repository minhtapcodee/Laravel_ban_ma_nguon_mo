<?php
namespace App\Http\Controllers\client\store;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\User;
use App\Models\Product;
use App\Models\Report;

class FollowController extends Controller
{

    public function follow($userId)
    {
        
        $authUser = auth()->user();
        $followedUser = User::findOrFail($userId);

        // Kiểm tra nếu người dùng không thể tự theo dõi chính mình
        if ($authUser->id === $followedUser->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Không thể tự theo dõi chính mình.',
            ], 400);
        }

        // Lấy danh sách người theo dõi của người dùng hiện tại và người được theo dõi
        $following = $authUser->following ?? [];
        $followers = $followedUser->followers ?? [];

        // Thêm vào danh sách nếu chưa theo dõi
        if (!in_array($userId, $following)) {
            $following[] = $userId;
            $followers[] = $authUser->id;

            // Cập nhật danh sách theo dõi và người theo dõi vào cơ sở dữ liệu
            $authUser->update(['following' => array_values($following)]);
            $followedUser->update(['followers' => array_values($followers)]);

            return response()->json([
                'status' => 'success',
                'redirect' => 'RELOAD',
                'message' => 'Đã theo dõi thành công!',
            ], 200);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Bạn đã theo dõi người này rồi.',
        ], 400);
    }

    // Unfollow a user
    public function unfollow($userId)
    {
        $authUser = auth()->user();
        $followedUser = User::findOrFail($userId);

        // Kiểm tra nếu người dùng không thể tự theo dõi chính mình
        if ($authUser->id === $followedUser->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Không thể tự theo dõi chính mình.',
            ], 400);
        }

        // Lấy danh sách người theo dõi của người dùng hiện tại và người được theo dõi
        $following = $authUser->following ?? [];
        $followers = $followedUser->followers ?? [];

        // Hủy theo dõi nếu đã theo dõi
        if (in_array($userId, $following)) {
            $following = array_diff($following, [$userId]);
            $followers = array_diff($followers, [$authUser->id]);

            // Cập nhật danh sách theo dõi và người theo dõi vào cơ sở dữ liệu
            $authUser->update(['following' => array_values($following)]);
            $followedUser->update(['followers' => array_values($followers)]);

            return response()->json([
                'status' => 'success',
                'redirect' => 'RELOAD',
                'message' => 'Đã hủy theo dõi thành công!',
            ], 200);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Bạn chưa theo dõi người này.',
        ], 400);
    }
}
