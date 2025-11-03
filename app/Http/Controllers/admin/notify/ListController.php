<?php

namespace App\Http\Controllers\admin\notify;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ListController extends Controller
{

    public function views()
    {
        return view('admin.notify.list');
    }

    
}
