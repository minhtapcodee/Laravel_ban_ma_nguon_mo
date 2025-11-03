<?php
namespace App\Http\Controllers\client\store;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;

class IndexController extends Controller
{
    public function view($id)
    {
        $products = Product::with('user')
        ->where("UserID",$id)
        ->orderBy('created_at', 'desc')
        ->paginate(12);
        $store = User::find($id);
        return view('client.store.index', compact('products','store'));
    }
}
