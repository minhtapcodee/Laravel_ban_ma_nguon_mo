<?php

namespace App\Http\Controllers\admin\bank;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ListController extends Controller
{
    public function view()
    {
        return view('admin.bank.list');
    }
}
