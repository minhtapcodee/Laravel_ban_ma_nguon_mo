<?php

namespace App\Http\Controllers\admin\withdraw;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ListController extends Controller
{
    public function pending()
    {
        $status = "pending";
        $type = "=";
        return view('admin.withdraw.list', compact('type','status'));
    }

    public function done()
    {
        $status = "pending";
        $type = "!=";
        return view('admin.withdraw.list', compact('type','status'));
    }
}
