<?php

namespace App\Http\Controllers\admin\news;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Http\Requests\admin\news\EditRequest;
use Illuminate\Http\JsonResponse;

class ActionController extends Controller
{
    public function edit($id)
    {
        $get = Post::find($id);

        if (!$get) {
            return redirect()->route('admin.news.list');
        }

        return view('admin.news.edit', compact('get'));
    }


    public function delete($id)
    {
        $get = Post::find($id);
        if (!$get) {
            return response()->json([
                'status' => "error",
                'message' => 'Bài đăng không tồn tại',
            ], 401);
        } else {
            $get->delete();
            return response()->json([
                'status' => "success",
                'message' => 'Xóa bài đăng thành công',
                'redirect' => 'RELOAD'
            ], 200);
        }
    }

    public function edit_post($id, EditRequest $request): JsonResponse
    {
        $get = Post::find($id);
        
        if (!$get) {
            return response()->json([
                'status' => "error",
                'message' => 'Bài đăng không tồn tại',
            ], 401);
        }

        $get->title = $request->title;
        $get->content = $request->content;

        $get->save();

        return response()->json([
            'status' => 'success',
            'message' => 'News updated successfully!',
        ]);
    }

}