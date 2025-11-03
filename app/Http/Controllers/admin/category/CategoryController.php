<?php

namespace App\Http\Controllers\admin\category;

use App\Http\Controllers\Controller;
use App\Actions\Categorys;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Categorys::$list;
        $images = Categorys::$images;

        return view('admin.categories.index', compact('categories', 'images'));
    }
}