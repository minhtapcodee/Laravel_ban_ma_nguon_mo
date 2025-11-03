<?php

namespace App\Http\Controllers\admin\category;

use App\Http\Controllers\Controller;
use App\Actions\Type;

class TypeController extends Controller
{
    public function index()
    {
        $types = Type::$list;
        return view('admin.types.index', compact('types'));
    }
}