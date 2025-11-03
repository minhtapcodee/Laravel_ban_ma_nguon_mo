<?php

namespace App\Http\Controllers\admin\notify;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Models\Notify;
use App\Http\Requests\admin\notify\AddRequest;

class ActionController extends Controller
{

    public function add_views(){
        return view('admin.notify.add');
    }

    public function add_post(AddRequest $request):JsonResponse{

        Notify::create([
            'title' => $request->title,
            'content' => $request->content,
        ]);


        return response()->json([
            'status' => "success",
            'message' => 'Thêm thông báo thành công.',
        ], 201);
    }

    public function delete($id): JsonResponse
    {
        $get = Notify::find($id);

        if (!$get) {
            return response()->json([
                'status' => "error",
                'message' => 'thông báo không tồn tại',
            ], 401);
        } else {
            $get->delete();
            return response()->json([
                'status' => "success",
                'message' => 'Xóa thông báo thành công',
                'redirect' => 'RELOAD'
            ], 200);
        }
    }
}
