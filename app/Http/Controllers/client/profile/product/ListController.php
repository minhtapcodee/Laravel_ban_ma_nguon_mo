<?php

namespace App\Http\Controllers\client\profile\product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\client\profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Product;

class ListController extends Controller
{
    public function view(){
        return view('client.profile.product.list');
    }
    public function sell(){
        return view('client.profile.product.sell');
    }
}
