<?php

namespace App\Http\Controllers\admin\account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function list(){
        return view('admin.account.member.list');
    }
}
