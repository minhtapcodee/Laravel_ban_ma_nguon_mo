<?php

namespace App\Http\Controllers\admin\product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ListController extends Controller
{

    public function all()
    {
        $status = "ALL";
        return view('admin.product.list', compact('status'));
    }


    public function pending()
    {
        $status = "pending";
        return view('admin.product.list', compact('status'));
    }

    public function done()
    {
        $status = "active";
        return view('admin.product.list', compact('status'));
    }

    public function cancel()
    {
        $status = "cancel";
        return view('admin.product.list', compact('status'));
    }
}
