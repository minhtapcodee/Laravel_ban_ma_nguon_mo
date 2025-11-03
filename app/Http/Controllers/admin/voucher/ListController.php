<?php

namespace App\Http\Controllers\admin\voucher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ListController extends Controller
{
    public function view()
    {
        return view('admin.voucher.list');
    }

}
