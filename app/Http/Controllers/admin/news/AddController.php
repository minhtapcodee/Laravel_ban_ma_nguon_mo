<?php

namespace App\Http\Controllers\admin\news;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Http\Requests\admin\news\AddRequest;
use Illuminate\Http\JsonResponse;

class AddController extends Controller
{
    public function view()
    {
        return view('admin.news.add');
    }

    public function post(AddRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Lưu ảnh vào storage
        $path = $request->file('thumbnail')->store('thumbnails', 'public');

        Post::create([
            'title' => $data['title'],
            'thumbnail' => $path,
            'content' => $data['content']
        ]);

        return response()->json([
            'status' => "success",
            'message' => 'Thêm bài viết thành công.',
            'redirect' => route('admin.news.list')
        ], 201);
    }
}
