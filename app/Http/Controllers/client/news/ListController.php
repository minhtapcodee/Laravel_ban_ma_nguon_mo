<?php

namespace App\Http\Controllers\client\news;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\client\profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Post;

class ListController extends Controller
{


    public function view()
    {
        $posts = Post::orderBy('created_at', 'desc')->paginate(6);
        return view('client.news.list', compact('posts'));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $posts = Post::where('title', 'like', "%$query%")
                     ->orWhere('content', 'like', "%$query%")
                     ->orderBy('created_at', 'desc')
                     ->paginate(6);

        return view('client.news.list', compact('posts', 'query'));
    }


}