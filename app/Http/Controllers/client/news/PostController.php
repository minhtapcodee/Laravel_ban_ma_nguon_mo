<?php

namespace App\Http\Controllers\client\news;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\client\profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Post;

class PostController extends Controller
{

    public function show($id)
    {
        $news = Post::findOrFail($id);
        return view('client.news.post', compact('news'));
    }

}
