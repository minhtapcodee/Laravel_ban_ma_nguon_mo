<?php

namespace App\Http\Controllers\admin\news;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Http\Requests\admin\news\AddRequest;
use Illuminate\Http\JsonResponse;

class ListController extends Controller
{
    public function view()
    {
        return view('admin.news.list');
    }
    public function index()
    {
        $posts = Post::latest()->get(); // hoặc phân trang nếu muốn

        return view('admin.news.list', compact('posts'));
    }
}
